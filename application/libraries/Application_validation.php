<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Application_validation {
    public function validate_marks(&$data)
    {
        $pairs = array(
            array('specialty_obt_mark', 'specialty_total_mark', 'specialty_percentage', 'Specialty'),
            array('fifth_obt_mark', 'fifth_total_mark', 'fifth_percentage', 'Fifth prof'),
            array('fourth_obt_mark', 'fourth_total_mark', 'fourth_percentage', 'Fourth prof'),
            array('third_prof_obt_mark', 'third_prof_total_mark', 'third_prof_percentage', 'Third prof'),
            array('second_prof_obt_mark', 'second_prof_total_mark', 'second_prof_percentage', 'Second prof'),
            array('first_prof_obt_mark', 'first_prof_total_mark', 'first_prof_percentage', 'First prof'),
            array('more_than_eighty_first_obt_mark', 'more_than_eighty_first_total_mark', 'more_than_eighty_first_percentage', 'First subject'),
            array('more_than_eighty_second_obt_mark', 'more_than_eighty_second_total_mark', 'more_than_eighty_second_percentage', 'Second subject'),
            array('more_than_eighty_third_obt_mark', 'more_than_eighty_third_total_mark', 'more_than_eighty_third_percentage', 'Third subject'),
        );
        foreach ($pairs as $pair) {
            list($obtained, $total, $percentage, $label) = $pair;
            $a = isset($data[$obtained]) ? trim((string) $data[$obtained]) : '';
            $b = isset($data[$total]) ? trim((string) $data[$total]) : '';
            if ($a === '' && $b === '') {
                $data[$percentage] = '';
                continue;
            }
            if (!is_numeric($a) || !is_numeric($b) || !is_finite((float) $a) || !is_finite((float) $b) || (float) $a < 0 || (float) $b <= 0 || (float) $a > (float) $b) {
                return $label . ': enter valid marks; obtained marks cannot exceed total marks, and total must be greater than zero.';
            }
            $data[$percentage] = number_format(((float) $a / (float) $b) * 100, 2, '.', '') . '%';
        }
        return '';
    }

    public function validate_uploads($files)
    {
        foreach ($files as $field => $file) {
            if (!isset($file['error'], $file['name'], $file['tmp_name'])) return 'Invalid file upload.';
            $names = is_array($file['name']) ? $file['name'] : array($file['name']);
            $errors = is_array($file['error']) ? $file['error'] : array($file['error']);
            $paths = is_array($file['tmp_name']) ? $file['tmp_name'] : array($file['tmp_name']);
            foreach ($names as $index => $name) {
                $error = isset($errors[$index]) ? $errors[$index] : UPLOAD_ERR_NO_FILE;
                if ($error === UPLOAD_ERR_NO_FILE) continue;
                if ($error !== UPLOAD_ERR_OK || empty($paths[$index]) || !is_uploaded_file($paths[$index])) return 'A document could not be uploaded. Please select it again.';
                $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $allowed = $field === 'two_photographs_attested' ? array('jpg', 'jpeg', 'png') : array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png');
                if (!in_array($extension, $allowed, true) || !$this->is_valid_file($paths[$index], $extension)) {
                    return 'A document is invalid, damaged, or has an unsupported file type. Allowed types: ' . implode(', ', $allowed) . '.';
                }
            }
        }
        return '';
    }

    public function is_valid_file($path, $extension)
    {
        if (!is_file($path) || filesize($path) === 0) return false;
        if ($extension === 'jpg' || $extension === 'jpeg' || $extension === 'png') {
            $info = @getimagesize($path);
            $expected = $extension === 'png' ? IMAGETYPE_PNG : IMAGETYPE_JPEG;
            if (!$info || $info[2] !== $expected || !function_exists('imagecreatefromstring')) return false;
            $image = @imagecreatefromstring(file_get_contents($path));
            if (!$image) return false;
            imagedestroy($image);
            return true;
        }
        if ($extension === 'pdf') {
            $handle = fopen($path, 'rb');
            $head = fread($handle, 8);
            fseek($handle, max(0, filesize($path) - 2048));
            $tail = stream_get_contents($handle);
            if (strpos($head, '%PDF-') !== 0 || !preg_match('/startxref\s+(\d+)\s+%%EOF\s*$/', $tail, $matches)) {
                fclose($handle);
                return false;
            }
            $offset = (int) $matches[1];
            if ($offset <= 0 || $offset >= filesize($path) || fseek($handle, $offset) !== 0) {
                fclose($handle);
                return false;
            }
            $xref = fread($handle, 128);
            fclose($handle);
            return strpos($xref, 'xref') === 0 || preg_match('/^\d+\s+\d+\s+obj\b/', $xref) === 1;
        }
        if ($extension === 'doc') {
            $handle = fopen($path, 'rb');
            $head = fread($handle, 8);
            fclose($handle);
            return $head === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1" && filesize($path) >= 512;
        }
        if ($extension === 'docx' && class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($path, ZipArchive::CHECKCONS) !== true) return false;
            $valid = $zip->locateName('[Content_Types].xml') !== false && $zip->locateName('word/document.xml') !== false;
            $zip->close();
            return $valid;
        }
        return false;
    }
}
