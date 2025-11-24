<?php
// Function to normalize dataset (min-max normalization)
function normalizeData($data) {
    $numFeatures = count($data[0]) - 1; // exclude label
    $minMax = [];

    // Find min and max for each feature
    for ($i = 0; $i < $numFeatures; $i++) {
        $col = array_column($data, $i);
        $minMax[$i] = ['min' => min($col), 'max' => max($col)];
    }

    // Normalize data
    $normalizedData = [];
    foreach ($data as $row) {
        $newRow = [];
        for ($i = 0; $i < $numFeatures; $i++) {
            $min = $minMax[$i]['min'];
            $max = $minMax[$i]['max'];
            $newRow[] = ($max != $min) ? ($row[$i] - $min) / ($max - $min) : 0;
        }
        $newRow[] = $row[$numFeatures]; // append class label
        $normalizedData[] = $newRow;
    }

    return [$normalizedData, $minMax];
}

// Function to normalize a new point based on dataset min/max
function normalizePoint($point, $minMax) {
    $normalized = [];
    foreach ($point as $i => $val) {
        $min = $minMax[$i]['min'];
        $max = $minMax[$i]['max'];
        $normalized[] = ($max != $min) ? ($val - $min) / ($max - $min) : 0;
    }
    return $normalized;
}

// Euclidean distance function
function euclideanDistance($point1, $point2) {
    $sum = 0;
    for ($i = 0; $i < count($point1); $i++) {
        $sum += pow($point1[$i] - $point2[$i], 2);
    }
    return sqrt($sum);
}

// KNN prediction function
function predict_knn($new_point, $data, $k = 3, $normalize = true) {
    if ($normalize) {
        list($data, $minMax) = normalizeData($data);
        $new_point = normalizePoint($new_point, $minMax);
    }

    // Calculate distances to all points
    $distances = [];
    foreach ($data as $row) {
        $distances[] = [
            'distance' => euclideanDistance($new_point, array_slice($row, 0, -1)),
            'label' => $row[count($row)-1]
        ];
    }

    // Sort distances ascending
    usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);

    // Take k nearest neighbors
    $neighbors = array_slice($distances, 0, $k);

    // Count the labels
    $counts = [];
    foreach ($neighbors as $n) {
        $counts[$n['label']] = ($counts[$n['label']] ?? 0) + 1;
    }

    // Return the class with the highest count
    arsort($counts);
    return key($counts);
}

//example dataset
$dataset = [
    [5.1, 3.5, 'A'],
    [4.9, 3.0, 'A'],
    [6.2, 3.4, 'B'],
    [5.9, 3.0, 'B']
];

$new_point = [5.0, 3.2];
$k = 3;

$predicted_class = predict_knn($new_point, $dataset, $k);
echo "Predicted class: $predicted_class\n";
?>
