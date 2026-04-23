<?php

namespace App\Libraries;

use Aws\S3\S3Client;

class S3Uploader
{
    protected $s3;
    protected $bucket;

    public function __construct()
    {
        $this->bucket = getenv('AWS_BUCKET');

        $this->s3 = new S3Client([
            'version' => 'latest',
            'region'  => getenv('AWS_DEFAULT_REGION'),
            'credentials' => [
                'key'    => getenv('AWS_ACCESS_KEY_ID'),
                'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);
    }

    public function upload($localPath, $s3Path)
    {
        $this->s3->putObject([
            'Bucket'     => $this->bucket,
            'Key'        => $s3Path,
            'SourceFile' => $localPath,
            'ACL'        => 'public-read',
        ]);
    
        // ✅ store only object key / path
        return $s3Path;
    }



    public function deleteByUrl($path)
    {
        if (empty($path)) {
            return;
        }
    
        $this->s3->deleteObject([
            'Bucket' => $this->bucket,
            'Key'    => ltrim($path, '/'),
        ]);
    }
public function deleteByName($filename)
{
    if (empty($filename)) {
        return;
    }

    $this->s3->deleteObject([
        'Bucket' => $this->bucket,
        'Key'    => 'uploads/blogs/' . ltrim($filename, '/'),
    ]);
}


public function deleteByName1($key)
{
    if (empty($key)) {
        return;
    }

    $this->s3->deleteObject([
        'Bucket' => $this->bucket,
        'Key'    => ltrim($key, '/'),
    ]);
}
}
