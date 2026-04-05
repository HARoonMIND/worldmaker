<?php

echo "Replace HR includes with Maker includes\n";
echo "======================================\n\n";

// Get current working directory
$cwd = getcwd();
echo "Current working directory: $cwd\n";

// Try different paths for views directory
$possiblePaths = [
    $cwd . '/resources/views',
    $cwd . '\resources\views',
    'D:\workspace\worldmaker.in\laravel\resources\views',
    __DIR__ . '\resources\views',
    __DIR__ . '/resources/views'
];

$viewsDir = null;
foreach ($possiblePaths as $path) {
    echo "Checking path: $path\n";
    if (is_dir($path)) {
        $viewsDir = $path;
        echo "✅ Found views directory: $path\n";
        break;
    } else {
        echo "❌ Not found: $path\n";
    }
}

if (!$viewsDir) {
    echo "❌ Could not find views directory!\n";
    
    // List contents of current directory
    echo "\nContents of current directory:\n";
    $items = scandir($cwd);
    foreach ($items as $item) {
        if ($item != '.' && $item != '..') {
            $fullPath = $cwd . DIRECTORY_SEPARATOR . $item;
            $type = is_dir($fullPath) ? 'DIR' : 'FILE';
            echo "  $type: $item\n";
        }
    }
    exit(1);
}

$replacedFiles = [];
$errorFiles = [];

// Recursive function to scan directory
function scanDirectory($dir) {
    echo "Scanning directory: $dir\n";
    $files = [];
    try {
        $items = scandir($dir);
        echo "  Found " . count($items) . " items in directory\n";
    } catch (Exception $e) {
        echo "❌ Cannot scan directory: $dir - " . $e->getMessage() . "\n";
        return $files;
    }
    
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') {
            continue;
        }
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            echo "  Scanning subdirectory: $path\n";
            $files = array_merge($files, scanDirectory($path));
        } else {
            // Debug: Show all files found and their extensions
            $basename = pathinfo($path, PATHINFO_BASENAME);
            echo "    Found file: $basename\n";
            
            // Check for .blade.php extension properly
            if (strpos($basename, '.blade.php') !== false) {
                $files[] = $path;
                echo "  ✅ Found blade file: $path\n";
            }
        }
    }
    
    return $files;
}

// Get all blade files
echo "Starting scan of views directory...\n";
$bladeFiles = scanDirectory($viewsDir);
echo "Scan completed.\n\n";

echo "Found " . count($bladeFiles) . " blade files\n\n";

if (empty($bladeFiles)) {
    echo "❌ No blade files found! Let's check what's in the views directory:\n";
    $items = scandir($viewsDir);
    foreach ($items as $item) {
        if ($item != '.' && $item != '..') {
            $fullPath = $viewsDir . DIRECTORY_SEPARATOR . $item;
            $type = is_dir($fullPath) ? 'DIR' : 'FILE';
            echo "  $type: $item\n";
        }
    }
}

foreach ($bladeFiles as $file) {
    $content = file_get_contents($file);
    $originalContent = $content;
    
    // Replace @include("hr. with @include("maker.
    $content = preg_replace('/@include\("hr\./', '@include("maker.', $content);
    
    // Replace @extends("hr. with @extends("maker.
    $content = preg_replace('/@extends\("hr\./', '@extends("maker.', $content);
    
    // Replace hr.layouts.partials. with maker.layouts.partials.
    $content = preg_replace('/hr\.layouts\.partials\./', 'maker.layouts.partials.', $content);
    
    // Only write if content changed
    if ($content !== $originalContent) {
        if (file_put_contents($file, $content)) {
            $replacedFiles[] = str_replace($cwd . '\\', '', $file);
            echo "✅ Updated: " . str_replace($cwd . '\\', '', $file) . "\n";
        } else {
            $errorFiles[] = str_replace($cwd . '\\', '', $file);
            echo "❌ Error updating: " . str_replace($cwd . '\\', '', $file) . "\n";
        }
    }
}

echo "\n=== Summary ===\n";
echo "✅ Successfully updated: " . count($replacedFiles) . " files\n";
echo "❌ Errors: " . count($errorFiles) . " files\n";

if (!empty($replacedFiles)) {
    echo "\nUpdated files:\n";
    foreach ($replacedFiles as $file) {
        echo "  - $file\n";
    }
}

if (!empty($errorFiles)) {
    echo "\nError files:\n";
    foreach ($errorFiles as $file) {
        echo "  - $file\n";
    }
}

echo "\nDone! 🎉\n";
