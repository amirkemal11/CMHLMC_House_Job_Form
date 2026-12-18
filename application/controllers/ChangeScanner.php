<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChangeScanner extends CI_Controller {

    public function scan()
    {
        $targetDate = $this->input->get('date');  // Example: 2025-02-17
        $folderPath = FCPATH;  // scan full project
        
        if (!$targetDate) {
            echo "Please provide date ?date=YYYY-MM-DD";
            return;
        }

        $results = $this->scanFolder($folderPath, $targetDate);

        echo "<h2>Modified files on: $targetDate</h2>";

        if (empty($results)) {
            echo "<p>No files changed on this date.</p>";
        } else {
            echo "<ul>";
            foreach ($results as $file) {
                echo "<li>$file</li>";
            }
            echo "</ul>";
        }
    }

    private function scanFolder($path, $targetDate)
    {
        $files = scandir($path);
        $changed = [];

        foreach ($files as $file) {
            if ($file == '.' || $file == '..') continue;

            $fullPath = $path . DIRECTORY_SEPARATOR . $file;

            $modified = date('Y-m-d', filemtime($fullPath));

            // If file or folder modified on given date
            if ($modified === $targetDate) {
                $changed[] = $fullPath;
            }

            // Recursively scan subfolders
            if (is_dir($fullPath)) {
                $sub = $this->scanFolder($fullPath, $targetDate);
                $changed = array_merge($changed, $sub);
            }
        }
        return $changed;
    }
}
