<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

function scanDirectoryForModels($directory) {
    $models = [];
    
    if (!is_dir($directory)) {
        return ['error' => 'Directory not found: ' . $directory];
    }
    
    $items = scandir($directory);
    
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $fullPath = $directory . '/' . $item;
        
        if (is_file($fullPath)) {
            $extension = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            
            if ($extension === 'gltf' || $extension === 'glb') {
                $models[] = [
                    'name' => ucfirst(str_replace(['_', '-'], ' ', pathinfo($item, PATHINFO_FILENAME))),
                    'path' => 'models/' . $item,
                    'folder' => '',
                    'type' => $extension
                ];
            }
        }
        elseif (is_dir($fullPath)) {
            $subItems = scandir($fullPath);
            foreach ($subItems as $subItem) {
                if ($subItem === '.' || $subItem === '..') continue;
                
                $subPath = $fullPath . '/' . $subItem;
                if (is_file($subPath)) {
                    $extension = strtolower(pathinfo($subItem, PATHINFO_EXTENSION));
                    
                    if ($extension === 'gltf' || $extension === 'glb') {
                        $models[] = [
                            'name' => ucfirst(str_replace(['_', '-'], ' ', $item)),
                            'path' => 'models/' . $item . '/' . $subItem,
                            'folder' => $item,
                            'type' => $extension
                        ];
                        break;
                    }
                }
            }
        }
    }
    
    return $models;
}

$modelsFolder = '../models';
$models = scanDirectoryForModels($modelsFolder);

usort($models, function($a, $b) {
    return strcasecmp($a['name'], $b['name']);
});

echo json_encode($models, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>