<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfigModel extends Model
{
    public function imageValidate()
    {
        $validated = $this->validate([
            'file' => [
                'uploaded[gambar]',
                'is_image[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/gif,image/png]',
                'max_size[gambar,4096]',
            ],
        ]);
        if ($validated) {
            $message = array('status' => "Valid");
        } else {
            $message = array('status' => $this->validator->getError("file"));
        }
        return $message;
    }

    public function pdfValidate()
    {
        $validated = $this->validate([
            'file' => [
                'uploaded[file]',
                'mime_in[file,application/pdf]',
                'max_size[file,5096]',
            ],
        ]);
        if ($validated) {
            $message = array('status' => "Valid");
        } else {
            $message = array('status' => $this->validator->getError("file"));
        }
        return $message;
    }
}
