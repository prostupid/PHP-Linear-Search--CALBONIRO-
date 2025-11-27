<?php
/**
 * PHP Linear Search Implementation - Web Version
 * 
 * This program demonstrates the Linear Search algorithm with a web interface.
 */

/**
 * Performs Linear Search on an array to find a target value
 * 
 * @param array $array The array to search through
 * @param mixed $target The value to search for
 * @return int The index of the target if found, -1 if not found
 */
function linearSearch($array, $target) {
    for ($i = 0; $i < count($array); $i++) {
        if ($array[$i] == $target) {
            return $i;
        }
    }
    return -1;
}

// Sample array
$sampleArray = [15, 42, 8, 99, 3, 67, 25, 11, 88, 50, "hello", "world", 7.5];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $searchValue = $_POST['search_value'];
    $resultIndex = linearSearch($sampleArray, $searchValue);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Linear Search</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .container { background: #f5f5f5; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; background: white; border-radius: 5px; }
        .success { color: #28a745; border-left: 4px solid #28a745; }
        .error { color: #dc3545; border-left: 4px solid #dc3545; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 PHP Linear Search Algorithm</h1>
        
        <div class="info">
            <strong>Available Array:</strong> <?php echo implode(', ', $sampleArray); ?>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="search_value">Enter value to search:</label>
                <input type="text" id="search_value" name="search_value" required 
                       placeholder="Enter a number or string...">
            </div>
            <button type="submit">Search</button>
        </form>

        <?php if (isset($resultIndex)): ?>
            <div class="result <?php echo $resultIndex != -1 ? 'success' : 'error'; ?>">
                <?php if ($resultIndex != -1): ?>
                    <h3>✓ Found!</h3>
                    <p><strong><?php echo htmlspecialchars($searchValue); ?></strong> found at index <?php echo $resultIndex; ?></p>
                <?php else: ?>
                    <h3>✗ Not Found</h3>
                    <p><strong><?php echo htmlspecialchars($searchValue); ?></strong> not found in the array</p>
                <?php endif; ?>
            </div>
            
            <div class="info">
                <h4>Algorithm Information:</h4>
                <p><strong>Array Size:</strong> <?php echo count($sampleArray); ?> elements</p>
                <p><strong>Search Method:</strong> Linear Search</p>
                <p><strong>Time Complexity:</strong> O(n)</p>
                <p><strong>Space Complexity:</strong> O(1)</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>