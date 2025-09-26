<?php
class FileUpload {
    public static function upload($file, $dir) {
        $target = $dir . basename($file["name"]);
        if (move_uploaded_file($file["tmp_name"], $target)) {
            return $target;
        }
        return false;
    }
}
