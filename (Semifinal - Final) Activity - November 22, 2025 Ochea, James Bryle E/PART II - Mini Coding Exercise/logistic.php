<?php
// Sigmoid function
function sigmoid($z) {
    return 1 / (1 + exp(-$z));
}

// Example linear model output
$z = 1.72;

// Calculate probability
$prob = sigmoid($z);

// Classification decision (threshold = 0.5)
$classification = ($prob >= 0.5) ? 1 : 0;

// Print results
echo "Linear model output (z): $z\n";
echo "Predicted probability: " . round($prob, 4) . "\n";
echo "Predicted class: $classification\n";
?>
