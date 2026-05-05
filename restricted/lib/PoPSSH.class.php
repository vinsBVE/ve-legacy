<?php
class PoPSSH {

    /**
     * Connexion ressource handler
     */
    protected $conn;
    protected $stream;
    protected $error;
    protected $host;
    protected $user;
    protected $pass;
    protected $port;
    protected $connected;
    protected $autoReconnect=false;

    /**
     * Constructor
     */
     public function __construct() {
        $this->conn=null;
        $this->stream=null;
    }

    public function clean() {
      $this->conn=null;
        $this->connected=false;
        $this->stream=null;
        $this->error= '';
        $this->host= '';
        $this->user= '';
        $this->pass= '';
    }

    /**
     * Opens en new connexion with authentification
     * @param $host string Host adress
     * @param $user string Login user
     * @param $pass string Login password
     * @param $port int Port number (default 22)
     * @return int 0=success 1=Can not connect to host 2=Authentification failure
     */
     public function openConnexion( $host, $user, $pass, $port=22 ) {

        // Check connexion ressource
        if( $this->conn != null ) { $this->closeConnexion(); $this->clean(); }

        // Checks args
        if( mb_strlen($host, PROJECT_CHARSET) == 0 || mb_strlen($user, PROJECT_CHARSET) == 0 || mb_strlen($pass, PROJECT_CHARSET) == 0) {
            return -1;
        }

        $this->host= $host;
        $this->user= $user;
        $this->pass= $pass;
        $this->port= $port;

        // Host connexion
        if( !$this->connect() ) return 1;

        // Authentification
        if( !$this->authentification() ) return 2;

        $this->connected= true;
        return 0;
    }

    /**
     *  Host connexion
     */
     protected function connect() {

        if ($this->conn=@ssh2_connect($this->host, $this->port)) {
            return true;
        }
        else {
            $this->error="Can not connected to ".$this->host.' '.$this->port;
            return false;
        }
    }

    /**
     * Connexion login
     */
     protected function authentification() {

        if ( @ssh2_auth_password($this->conn, $this->user, $this->pass ) ) {
            return true;
        }
        else {
            $this->error="Invalid login";
            return false;
        }
     }

     /**
      * Disconnexion
      */
     public function closeConnexion() {
        $this->conn= null;
     }

     /**
      * Sends file via SSH2_SCP
      * @param string $localFile Path to the local file to send
      * @param string $remoteFile Path to the remote file
      * @param int $permission File permissions of the created remote file
      */
     public function sendFile( $localFile, $remoteFile, $permission= 0777 ) {
        if( !file_exists( $localFile ) ) {
          $this->error= "Unable to find local file ($localFile)";
            return false;
        }
        if ( @ssh2_scp_send($this->conn, $localFile, $remoteFile, $permission) ) {
            return true;
        }

        // If connexion is lost and autoreconnect enable, try to reconnect
        if( $this->autoReconnect ) { $this->reconnect(); }
        if ( @!ssh2_scp_send($this->conn, $localFile, $remoteFile, $permission) ) {
            $this->error="Can not transfer file (from $localFile to $remoteFile)";
            return false;
        }
        return true;
     }

     /**
      * Gets file via SSH2_SCP
      * @param string $remoteFile Path to the remote file
      * @param string $localFile Path to the local file to send
      */
      public function getFile( $remoteFile, $localFile ) {

        if ( @!ssh2_scp_recv($this->conn, $remoteFile, $localFile) ) {
        	// If connexion is lost and autoreconnect enable, try to reconnect
            if( $this->autoReconnect ) { $this->reconnect(); }

	        if ( @!ssh2_scp_recv($this->conn, $remoteFile, $localFile) ) {
	            $this->error="Can not get file";
	            return false;
	        }
        }
        if( !file_exists( $localFile ) ) {
            $this->error= "Recieve failed : unable to find local file $localFile";
            return false;
        }
        return true;
      }

      /**
       * Exec command
       */
	 public function execCommand($command, $connexionTestMode=false, $timeout=100, $marker="#EOC#", $recursiveCounter=1) {

		$maxRecursivity = 10;
		$idLog=array_pop(explode('/',$_SERVER['SCRIPT_NAME'])).' > ';
		if (mb_substr(trim($command), -1, 1, PROJECT_CHARSET)!==';') $command.=';';
		$markedCommand=$command." echo '".$marker."'; ";
		if (!($stream=ssh2_exec($this->conn, $markedCommand))) {
		}
		else{
			stream_set_blocking($stream, true);
			stream_set_timeout($stream, $timeout);
			$data=trim(stream_get_contents($stream));
			if (mb_strpos($data, $marker, 0, PROJECT_CHARSET)===false){
				if($recursiveCounter<$maxRecursivity){
					sleep(1);
					$this->connect();
					$this->authentification();
					$data = $this->execCommand($command, $connexionTestMode, $timeout, $marker, ($recursiveCounter+1));
				}
				else{
				}
			}
			else{
				$data = str_replace($marker, '', $data);
			}
			return $data;
		}
		return false;
	}

       /**
        * Check if the given file exists on the remote host by sending a ls command
        */
       public function fileExists( $file ) {

       	if( basename(rtrim($this->execCommand( "ls -d $file 2>/dev/null" ))) != basename($file) ) {
       		if( $this->autoReconnect ) {
       		   $this->reconnect();
       		}
            return basename(rtrim($this->execCommand( "ls -d $file 2>/dev/null" ))) == basename($file);
       	}
        return true;
       }

       public function fileContents( $file ) {

        if( !$this->fileExists( $file ) ) return '';

       	$return= rtrim( $this->execCommand( "cat $file" ));
        if (mb_strlen($return, PROJECT_CHARSET) == 0) {
        	if( $this->autoReconnect ) { $this->reconnect(); }
            $return= rtrim( $this->execCommand( "cat $file" ));
        }
        return $return;
       }

       public function getError() {
        return $this->error;
       }

       /**
        * Reconnect using last connexion datas
        */
       protected function reconnect() {

        // Check if connected
        if( $this->execCommand( "echo test", true ) == 'test' )
            return true;

         return ( $this->connect() && $this->authentification() );
       }

       /**
        * Enables auto reconnect
        */
       public function setAutoReconnect() {
       	$this->autoReconnect= true;
       }

       /**
        * Check
        */

}
?>