<?php
/**
 * A class to handle files (create, read, write...)
 *
 */
class File
{
   var $filename;

   /**
    * Constructor
    * will take care of creating the file if it does not exists.
    * @param string $file
    */
   function File($file)
   {       
      if (empty($file))
         die('Filename should not be empty');

      $this->filename = $file;

      //if the file does not exists and we can not create it, terminate the script
      if (!$this->exists() && !$this->create())
         die('Unable to find/create the file');
         
      /*if ( !$this->exists() )
      {          
          $this->create();
      }*/
   }

   /**
    * checks if the file exists or not!
    * @return bool
    */
   function exists()
   {
      return file_exists($this->filename);
   }

   /**
    * This method will attempt to create a file if it does not exists.
    * @return bool
    */
   function create()
   {
      //if the file exists, save the trouble opening it.
      if ($this->exists())
         return true;

      return $this->putContents(null);
   }

   /**
    * reads the file's contents and returns it..
    * @return string
    */
   function getContents()
   {
      return @file_get_contents($this->filename);
   }

   /**
    * writes to the file..
    * @param string $content
    * @return bool
    */
   function putContents($content)
   {       
      $fp = fopen($this->filename, 'wb');      
      $write = @fwrite($fp, $content);
      @fclose($fp);

      return !($write === false);
   }

   /**
    * append data to the file..
    * @param string $content
    * @return bool
    */
   function append($content)
   {
      $fp = @fopen($this->filename, 'ab');
      $append = @fwrite($fp, $content);
      @fclose($fp);

      return !($append === false);
   }

   /**
    * deletes the file..
    * @return bool
    */
   function delete()
   {
      return @unlink($this->filename);
   }
}
?>