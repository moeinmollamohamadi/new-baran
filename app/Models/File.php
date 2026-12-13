<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SplFileInfo;

class File extends Model
{
    protected $guarded = ['id'];

    public static function verifyFile(string $filePath, array $white_extensions, array $white_types)
    {
        $file = new SplFileInfo($filePath);

        if (!in_array($file->getExtension(), $white_extensions)) return false;
        if (!in_array($file->getType(), $white_types)) return false;

        return true;
    }

    public static function addFile(string $scope, string $filePath, bool $move = false): int
    {
        $file = new SplFileInfo($filePath);

        $extension = $file->getExtension();
        $type = $file->getType();

        $fileHash = md5_file($filePath);
        $securePath = md5(random_bytes(10));

        $scope ??= 'noscope';

        $newFile = "uploads/$scope-" . date('Ymdhis') . "-$securePath-$fileHash.$extension";
        $newPath = base_path(env('PASSITO') . '/' . $newFile);

        if ($move) {
            rename($filePath, $newPath);
        } else {
            copy($filePath, $newPath);
        }

        return File::query()->insertGetId([

            'address' => $newFile,
            'driver' => 'public',
            'scope' => $scope,
            'type' => $type,

            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function getFileUrl($fid): string
    {
        $file = File::query()->find($fid);
        return $file ? url($file->getPath()) : '';
    }

    public function getPath(): string
    {
        return $this->address;
    }

    public static function getFilePath($fid): string
    {
        $file = File::query()->find($fid);
        return $file ? $file->getPath() : '';
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getUrl(): string
    {
        return url($this->getPath());
    }

    public function delete()
    {
        if (file_exists($this->getPath())) unlink($this->getPath());
        return parent::delete();
    }
}
