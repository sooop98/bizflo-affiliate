<?php

namespace App\Libraries;

use CodeIgniter\Files\FileSizeUnit;

class FileHandler
{
    /**
     * 파일 업로드 처리
     *
     * @param \CodeIgniter\Files\File $file 업로드된 파일 객체
     * @param string $uploadPath 저장할 디렉토리 경로 (가상 폴더 경로 'uploads/' 기준)
     * @param array $allowedExtensions 허용된 파일 확장자 (예: ['jpg', 'jpeg', 'png', 'gif'])
     * @param int $maxSize 최대 파일 크기 (KB 단위)
     * @return string|false 저장된 파일 경로 (성공 시) 또는 false (실패 시)
     */
    public function uploadFile($file, string $uploadPath, array $allowedExtensions = [], int $maxSize = 1024)
    {
        // 파일 유효성 검사
        if (!isset($file) || !$file->isValid() || $file->hasMoved()) {
            return false;
        }

        // 확장자 검사
        $extension = $file->getExtension();
        if (!empty($allowedExtensions) && !in_array(strtolower($extension), $allowedExtensions)) {
            return false;
        }

        // 파일 크기 검사
        if ($file->getSizeByBinaryUnit(FileSizeUnit::KB) > $maxSize) {
            return false;
        }

        // 업로드 경로 생성
        $fullUploadPath = env('FILE_UPLOAD_REAL_PATH') . '/' . $uploadPath;
        if (!is_dir($fullUploadPath)) {
            mkdir($fullUploadPath, 0755, true);
        }

        // 고유한 파일명 생성
        $newFileName = $file->getRandomName();

        // 파일 이동
        $file->move($fullUploadPath, $newFileName);

        // 저장된 파일 경로 반환
        return $uploadPath . '/' . $newFileName;
    }

    /**
     * 파일 삭제 처리
     *
     * @param string $filePath 삭제할 파일 경로 (가상 폴더 경로 'uploads/' 기준)
     * @return bool 삭제 성공 여부
     */
    public function deleteFile(string $filePath): bool
    {
        $fullFilePath = env('FILE_UPLOAD_REAL_PATH') . '/' . $filePath;

        if (file_exists($fullFilePath)) {
            return unlink($fullFilePath);
        }

        return false;
    }
}