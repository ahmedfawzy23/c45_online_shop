<?php
namespace Classes\Helpers;

class Img
{
    public $newName;
    private $tmp;
    public function __construct($img)
    {
        $name = $img['name'];
        $this->tmp = $img['tmp_name'];
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $this->newName = uniqid() . '.' . $ext;
    }

    public function upload($path, $oldname = null)
    {
        if ($oldname) {
            self::delete($path, $oldname);
        }
        move_uploaded_file($this->tmp, $path . '/' . $this->newName);
    }

    public static function delete($path, $oldname)
    {
        if (file_exists($path . '/' . $oldname)) {
            unlink($path . '/' . $oldname);
        }
    }
}
