<?php
require_once Application::getPathBeginning().'/private/GestionLog.class.php';
require_once Application::getPathBeginning().'/restricted/lib/PHPExec.class.php';

class PDFRetreatment {
	private static $instance = array();
	/**
	 * The resource return by proc_open() function.
	 *
	 * @var resource
	 */
	private static $resource = false;
	/**
	 * Path to the lock file
	 * @var string
	 */
	private static $lock_file = false;
	/**
	 * The id of PDF to be retreated.
	 * @var int
	 */
	private $id;
	/**
	 * The PDF company id.
	 * @var int
	 */
	private $company;
	/**
	 * Density for convertion
	 * @var int
	 */
	private $density = 100;

	/**
	 *
	 * @var unknown_type
	 */
	private $voFilePath;
	private $voSavedPath;
	private $tmpFilePath;

	public function __construct($pdf_id, $density = 100) {
		$lock = new GestionLog();
		self::$lock_file = $lock->generateFileFullPath('PDFRetreament.lock', 'Lock');

		$this->init($pdf_id, $density);
	}

	// {{{ Process manage methods
	/**
	 * If a process is already running call PDFRetreatment::survey() to check
	 * information. Else start the convert process and call
	 *  PDFRetreatment::survey() too.
	 *
	 * @param  int  $pdf_id The PDF ID
	 * @param  int  $density The convertion dpi
	 * @return string
	 * @access public
	 * @static
	 */
	public function retreat() {
		$info = $this->getCurrentProcessInformation();
		if (is_null($info)) {
			$this->saveOriginal();
			$cmd = $this->getConvertCmd();
			@unlink($this->tmpFilePath);
			$null1 = $null2 = array();
			self::$resource = proc_open($cmd, $null1, $null2);
			$this->generateLockFileContent();
		} else {
			print "A process is already running (PDF ${info['id']})\n";
		}
		$this->survey();
		self::ending();
		
		if(is_file($this->voSavedPath)) {
		$original_file_size  = filesize($this->voSavedPath);
		if (($original_file_size / (1024*1024*1024)) > 1) {
			$original_file_size = round($original_file_size / (1024*1024*1024), 2).' Go';
		} elseif (($original_file_size / (1024*1024)) > 1) {
			$original_file_size = round($original_file_size / (1024*1024), 2).' Mo';
		} else {
			$original_file_size = round($original_file_size / 1024, 2).' Ko';
		}
		}
		else {
			throw new ErrorException('Error :: VO Saved file '.$this->voSavedPath.' does not exist.');
		}
		
		if(is_file($this->tmpFilePath)) {
		$retreated_file_size = filesize($this->tmpFilePath);
		if (($retreated_file_size / (1024*1024*1024)) > 1) {
			$retreated_file_size = round($retreated_file_size / (1024*1024*1024), 2).' Go';
		} elseif (($retreated_file_size / (1024*1024)) > 1) {
			$retreated_file_size = round($retreated_file_size / (1024*1024), 2).' Mo';
		} else {
			$retreated_file_size = round($retreated_file_size / 1024, 2).' Ko';
		}
		}
		else {
			throw new ErrorException('Error :: Unsuccesful treatment. Temp file '.$this->tmpFilePath.' does not exist. <br /> VO Saved file '.$this->voSavedPath.' maybe corrupted file.');
		}
		print "<p>Original PDF size : $original_file_size<br/>New PDF size : $retreated_file_size</p>";
		return '<br/><input type="button" onclick="self.location.href = \''.$_REQUEST['TraitementGlobalURL'].'?sourceID='.$this->id.'\'" value="Display PDF" />';
	}

	/**
	 * Kill the current process.
	 *
	 * @return void
	 */
	public function kill() {
		//$pid = $this->getPID();
		$pid = posix_getpid();
		if (!is_null($pid)) {
			$cmd = 'kill '.$pid;
			PHPExec::run($cmd);
			self::ending();
		}
		if (is_file(self::$lock_file)) {
			return 'kill failure !!!';
		}
		return 'killed !!!';
	}

	/**
	 * Unlink the lock file to let start again.
	 *
	 * @return unknown_type
	 */
	private function ending() {
		print '<p style="color: green;">The process is finished.</p>';
		flush();
		if (self::$resource) {
			proc_close(self::$resource);
		}
		if (is_file(self::$lock_file)) {
			unlink(self::$lock_file);
		}
	}

	/**
	 * Display the PDF file in the browser or display
	 * "The PDF can't be displayed !!!" is corrupt file.
	 *
	 * @return unknown_type
	 */
	public function displayPDF() {
		$file = new finfo(FILEINFO_MIME);
		if (is_file($this->tmpFilePath) && preg_match('/application\/pdf/', $file->file($this->tmpFilePath))) {
			header('Content-Type: '.$file->file($this->tmpFilePath), true);
			readfile($this->tmpFilePath);
		} else {
			print "The PDF can't be displayed !!!<br/>";
		}
	}

	/**
	 * Copy the temp retreated PDF to the vo file.
	 *
	 * @return string
	 * @throws ErrorException if temp retreated PDF doesn't exist or if the copy
	 *                        failed
	 */
	public function eraseVO() {
		if (!is_file($this->tmpFilePath)) {
			throw new ErrorException('You have to retreat first.');
		}
		if (!copy($this->tmpFilePath, $this->voFilePath)) {
			throw new ErrorException('The copy from '.$this->tmpFilePath.' to '.$this->voFilePath.' failed !!!');
		}
		mysql_load_balanced_query('UPDATE PDF SET PDFStatus="AwaitingProcess" WHERE ID="'.$this->id.'"');
		return '<span style="color: green">The copy succeed</span><br/><input type="button" onclick="self.location.href = \''.$_REQUEST['TraitementGlobalURL'].'?sourceID='.$this->id.'\'" value="Display PDF" />';
	}
	// }}}

	/**
	 * Initialize information
	 *
	 * @return void
	 * @throws RuntimeException If mysql error expected
	 * @throws ErrorException   If result count is not exactly 1
	 */
	private function init($pdf_id, $density) {
		$query = '
			SELECT
				ID AS id,
				IDSociete AS company_id
			FROM PDF
			WHERE
				ID = '.$pdf_id;
		$result = mysql_load_balanced_query($query);
		if (!$result) {
			throw new RuntimeException('MYSQL ERROR ('.mysql_errno().'): '.mysql_error());
		}
		$count = mysql_num_rows($result);
		if (0 == $count) {
			throw new ErrorException('Bad PDF ID, no result found');
		}
		if (1 != $count) {
			throw new ErrorException('Bad result count ('.$count.')');
		}
		$row           = mysql_fetch_object($result);
		$this->id      = $row->id;
		$this->company = $row->company_id;

		$this->density   = (int)$density;

		$baseFilePath      = Application::getPathBeginning().'/pdf/vo_'.Application::getSiteId();
		$this->voFilePath  = $baseFilePath.'/'.$this->company.'/'.$this->id.'_VO.pdf';
		$this->voSavedPath = $baseFilePath.'_retreated/'.$this->company.'/'.$this->id.'_VO.pdf';
		$this->tmpFilePath = '/tmp/'.md5($this->company.'-'.$this->id).'.pdf';
	}

	/**
	 * Generate the content of the lock file.
	 *
	 * @return void
	 */
	private function generateLockFileContent() {
		$data = proc_get_status(self::$resource);
		file_put_contents(self::$lock_file,
			'start='.time()."\n".
			'id='.$this->id."\n".
			'density='.$this->density."\n".
			'pid='.$data['pid']."\n".
			'cmd='.$data['command']."\n");
	}

	/**
	 * Convert an original PDF into a JPG encapsulated PDF.
	 *
	 * @param int $density[optional] JPG dpi value, default value is 100
	 * @return void
	 */
	private function getConvertCmd() {
		$source = $this->voSavedPath;
		if (!is_file($source)) {
			throw new ErrorException('The file '.$source.' is missing');
		}
		$target = $this->tmpFilePath;

		return $cmd = 'convert -density '.$this->density.' '.$source.' '.$target;
	}

	/**
	 * Return the content of the lock file or display PDF.
	 *
	 * @return NULL|string|array
	 * @access public
	 * @static
	 */
	private function getCurrentProcessInformation() {
		if (!is_file(self::$lock_file)) {
			return NULL;
		}
		$info = file_get_contents(self::$lock_file);
		$info = preg_replace('/\s+/', '&', trim($info));
		$info_ar = array();
		parse_str($info, $info_ar);
		return $info_ar;
	}

	/**
	 * Return treu if the copy succed.
	 *
	 * @return bool
	 * @throws ErrorException   If original file is not a PDF or doesn't exist
	 * @throws RuntimeException If the copy failed
	 */
	private function saveOriginal() {
		$file = new finfo(FILEINFO_MIME);
		if ( preg_match('/application\/pdf/', $file->file($this->voSavedPath)) ) {
			return true;
		}
		if ( !preg_match('/application\/pdf/', $file->file($this->voFilePath)) ) {
			throw new ErrorException('Original file '.$this->voFilePath.' does not exist or is not a PDF.');
		}

		$target_dir = dirname($this->voSavedPath);
		if (!is_dir($target_dir)) {
			mkdir($target_dir, 0777, true);
		}

		if (!copy($this->voFilePath, $this->voSavedPath)) {
			throw new RuntimeException('The copy failed from '.$this->voFilePath.' to '.$this->voSavedPath);
		}
		return true;
	}

	/**
	 * Display information about the running process.
	 *
	 * @return void
	 */
	private function survey() {
		$details = $this->getCurrentProcessInformation();
		if (is_null($details)) {
				return;
		}
		$time = $details['start'];
		$pid  = $details['pid'];
		do {
			$out  = array();
			$err  = 0;
			PHPExec::run('ps u -p '.$pid, $out, $err);
			$running = false;
			$button  = '';
			if (count($out) == 2) {
				$cols = preg_split('/\s+/', trim($out[0]));
				$data = preg_split('/\s+/', trim($out[1]), count($cols));
				$info = array();
				foreach ($cols as $i => $c) {
					$info[$c] = $data[$i];
					if ($c == 'TIME') {
						$info['TIME'] = gmdate('H:i:s', time()-$time);
						$hash = 'T'.time();
					} elseif (($c == '%MEM') && ($info['%MEM'] > 40)) {
						$info['%MEM'] = '<span style="color: red;"><strong>'.$info['%MEM'].'</strong> critical level</span>';
						$button = '<br/><input type="button" onclick="self.location.href = \''.$_REQUEST['TraitementGlobalURL'].'?sourceID='.$this->id.'&kill=stop\'" value="Kill the process" />';
					}
				}

				// size of memory usage
				$memory_size = $info['VSZ'] + $info['RSS'];
				$mem_size_mo = round($memory_size / 1024, 2);
				$mem_size_go = round($memory_size / (1024*1024), 2);
				$memory_size = $mem_size_go < 1 ? $mem_size_mo.' Mo' : $mem_size_go.' Go';

				print '<p id="'.$hash.'">=====================================<br/>'.
			          "CPU usage : ${info['%CPU']} %<br/>".
			          "Memory usage : ${info['%MEM']} % ($memory_size)<br/>".
			          "Elapsed time : ${info['TIME']}<br/>".
				      "$button</p>\n".
				      '<script type="text/javascript">self.location.hash = "#'.$hash.'";</script>'."\n";
				flush();
				sleep(5);
				$running = true;
			}
		} while ($running && in_array($info['STAT'], array('R', 'S', 'D')));
	}
}