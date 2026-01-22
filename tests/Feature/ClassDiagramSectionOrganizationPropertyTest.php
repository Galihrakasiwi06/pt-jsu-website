<?php

/**
 * Property-Based Tests for Class Diagram Section Organization
 * 
 * Feature: class-diagram-improvement
 * These tests validate universal properties that should hold across all valid executions.
 */

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Property 1: Section Organization Consistency
 * Feature: class-diagram-improvement, Property 1: Section Organization Consistency
 * Validates: Requirements 1.1, 1.2, 1.4
 * 
 * For any functional area in the class diagram, all classes within that area should have 
 * consistent color coding, proper section headers, and be positioned within the designated section boundaries
 * 
 * @var \Tests\TestCase $this
 */
test('property: section organization consistency across functional areas', function () {
    $iterations = 100; // Run property test multiple times
    
    for ($i = 0; $i < $iterations; $i++) {
        // Read the class diagram XML file
        $diagramPath = base_path('class-diagram-ecommerce-pt-jsu.drawio');
        
        if (!file_exists($diagramPath)) {
            $this->fail('Class diagram file not found: ' . $diagramPath);
        }
        
        $xmlContent = file_get_contents($diagramPath);
        $xml = simplexml_load_string($xmlContent);
        
        if (!$xml) {
            $this->fail('Failed to parse class diagram XML');
        }
        
        // Define expected functional areas and their properties
        $expectedSections = [
            'User Management' => [
                'classes' => ['User', 'Admin', 'Customer', 'Staff'],
                'color_scheme' => ['#d5e8d4', '#f8cecc', '#fff2cc'], // Green, Red, Yellow tones
                'position_bounds' => ['x_min' => 0, 'x_max' => 650, 'y_min' => 100, 'y_max' => 700]
            ],
            'Product Management' => [
                'classes' => ['Product', 'ProductPhoto'],
                'color_scheme' => ['#dae8fc', '#e1d5e7'], // Blue, Purple tones
                'position_bounds' => ['x_min' => 650, 'x_max' => 1300, 'y_min' => 100, 'y_max' => 500]
            ],
            'Order Management' => [
                'classes' => ['Order', 'OrderItem'],
                'color_scheme' => ['#ffe6cc', '#f0f0f0'], // Orange, Gray tones
                'position_bounds' => ['x_min' => 1300, 'x_max' => 1800, 'y_min' => 100, 'y_max' => 500]
            ],
            'Stock Management' => [
                'classes' => ['StockBatch', 'StockReport'],
                'color_scheme' => ['#f8cecc', '#f0f0f0'], // Red, Gray tones
                'position_bounds' => ['x_min' => 650, 'x_max' => 1300, 'y_min' => 500, 'y_max' => 800]
            ],
            'Notification System' => [
                'classes' => ['Notification'],
                'color_scheme' => ['#e1d5e7'], // Purple tones
                'position_bounds' => ['x_min' => 350, 'x_max' => 650, 'y_min' => 450, 'y_max' => 700]
            ]
        ];
        
        // Extract all class elements from XML
        $classElements = [];
        foreach ($xml->xpath('//mxCell[@value and contains(@style, "swimlane")]') as $cell) {
            $className = (string)$cell['value'];
            $style = (string)$cell['style'];
            $geometry = $cell->mxGeometry;
            
            if ($geometry) {
                $x = (int)$geometry['x'];
                $y = (int)$geometry['y'];
                
                $classElements[$className] = [
                    'style' => $style,
                    'x' => $x,
                    'y' => $y,
                    'fill_color' => extractFillColor($style)
                ];
            }
        }
        
        // Property: Each functional area should have consistent organization
        foreach ($expectedSections as $sectionName => $sectionConfig) {
            $sectionClasses = [];
            
            // Find classes that belong to this section
            foreach ($sectionConfig['classes'] as $expectedClass) {
                if (isset($classElements[$expectedClass])) {
                    $sectionClasses[$expectedClass] = $classElements[$expectedClass];
                }
            }
            
            // Skip if no classes found for this section
            if (empty($sectionClasses)) {
                continue;
            }
            
            // Property 1.1: Classes should be positioned within section boundaries
            foreach ($sectionClasses as $className => $classData) {
                $bounds = $sectionConfig['position_bounds'];
                
                expect($classData['x'])
                    ->toBeGreaterThanOrEqual($bounds['x_min'])
                    ->toBeLessThanOrEqual($bounds['x_max'])
                    ->and($classData['y'])
                    ->toBeGreaterThanOrEqual($bounds['y_min'])
                    ->toBeLessThanOrEqual($bounds['y_max']);
            }
            
            // Property 1.2: Classes should use colors from the expected color scheme
            foreach ($sectionClasses as $className => $classData) {
                $fillColor = $classData['fill_color'];
                if ($fillColor) {
                    expect($sectionConfig['color_scheme'])
                        ->toContain($fillColor);
                }
            }
            
            // Property 1.4: Section should have consistent spacing
            if (count($sectionClasses) > 1) {
                $positions = array_map(function($class) {
                    return ['x' => $class['x'], 'y' => $class['y']];
                }, $sectionClasses);
                
                // Check that classes are not overlapping (minimum 50px spacing)
                $minSpacing = 50;
                foreach ($positions as $i => $pos1) {
                    foreach ($positions as $j => $pos2) {
                        if ($i !== $j) {
                            $distance = sqrt(pow($pos1['x'] - $pos2['x'], 2) + pow($pos1['y'] - $pos2['y'], 2));
                            expect($distance)->toBeGreaterThan($minSpacing);
                        }
                    }
                }
            }
        }
        
        // Property: Section headers should exist for each functional area
        $headerElements = [];
        foreach ($xml->xpath('//mxCell[contains(@style, "text") and contains(@style, "fontSize")]') as $cell) {
            $headerText = (string)$cell['value'];
            if (!empty($headerText) && strlen($headerText) > 5) {
                $headerElements[] = $headerText;
            }
        }
        
        // At least one header should exist (the main title)
        expect(count($headerElements))->toBeGreaterThan(0);
        
        // Property: Diagram should have a main title
        $hasMainTitle = false;
        foreach ($headerElements as $header) {
            if (stripos($header, 'Class Diagram') !== false || 
                stripos($header, 'E-commerce') !== false ||
                stripos($header, 'PT Jaya Satwa Unggul') !== false) {
                $hasMainTitle = true;
                break;
            }
        }
        expect($hasMainTitle)->toBeTrue();
    }
})->group('property-based');

/**
 * Helper method to extract fill color from style string
 */
function extractFillColor(string $style): ?string {
    if (preg_match('/fillColor=([^;]+)/', $style, $matches)) {
        return $matches[1];
    }
    return null;
}

/**
 * Property 3: Spacing Consistency
 * Feature: class-diagram-improvement, Property 3: Spacing Consistency
 * Validates: Requirements 1.5, 6.2
 * 
 * For any pair of adjacent classes in the diagram, the spacing between them should meet 
 * minimum readability standards and follow consistent alignment rules
 * 
 * @var \Tests\TestCase $this
 */
test('property: spacing consistency between adjacent classes', function () {
    $iterations = 50;
    
    for ($i = 0; $i < $iterations; $i++) {
        $diagramPath = base_path('class-diagram-ecommerce-pt-jsu.drawio');
        
        if (!file_exists($diagramPath)) {
            $this->fail('Class diagram file not found');
        }
        
        $xmlContent = file_get_contents($diagramPath);
        $xml = simplexml_load_string($xmlContent);
        
        if (!$xml) {
            $this->fail('Failed to parse class diagram XML');
        }
        
        // Extract all class positions and dimensions
        $classes = [];
        foreach ($xml->xpath('//mxCell[@value and contains(@style, "swimlane")]') as $cell) {
            $className = (string)$cell['value'];
            $geometry = $cell->mxGeometry;
            
            if ($geometry) {
                $classes[$className] = [
                    'x' => (int)$geometry['x'],
                    'y' => (int)$geometry['y'],
                    'width' => (int)$geometry['width'],
                    'height' => (int)$geometry['height']
                ];
            }
        }
        
        // Property: Minimum spacing requirements
        $minHorizontalSpacing = 30; // Minimum horizontal gap
        $minVerticalSpacing = 30;   // Minimum vertical gap
        
        foreach ($classes as $class1Name => $class1Data) {
            foreach ($classes as $class2Name => $class2Data) {
                if ($class1Name === $class2Name) continue;
                
                // Calculate actual spacing between classes
                $horizontalGap = calculateHorizontalGap($class1Data, $class2Data);
                $verticalGap = calculateVerticalGap($class1Data, $class2Data);
                
                // Property: Classes should not overlap
                if (areClassesAdjacent($class1Data, $class2Data, 100)) {
                    expect($horizontalGap)->toBeGreaterThanOrEqual(0);
                    expect($verticalGap)->toBeGreaterThanOrEqual(0);
                    
                    // Property: Adjacent classes should have adequate spacing
                    if ($horizontalGap < 200 && $verticalGap < 200) {
                        expect($horizontalGap >= $minHorizontalSpacing || $verticalGap >= $minVerticalSpacing)
                            ->toBeTrue();
                    }
                }
            }
        }
        
        // Property: Canvas utilization should be reasonable (not too sparse, not too crowded)
        if (count($classes) > 0) {
            $totalArea = 0;
            $minX = PHP_INT_MAX; $maxX = 0; $minY = PHP_INT_MAX; $maxY = 0;
            
            foreach ($classes as $class) {
                $totalArea += $class['width'] * $class['height'];
                $minX = min($minX, $class['x']);
                $maxX = max($maxX, $class['x'] + $class['width']);
                $minY = min($minY, $class['y']);
                $maxY = max($maxY, $class['y'] + $class['height']);
            }
            
            $usedCanvasArea = ($maxX - $minX) * ($maxY - $minY);
            $utilizationRatio = $totalArea / $usedCanvasArea;
            
            // Property: Canvas utilization should be between 10% and 70%
            expect($utilizationRatio)->toBeGreaterThan(0.1)->toBeLessThan(0.7);
        }
    }
})->group('property-based');

/**
 * Helper method to calculate horizontal gap between two classes
 */
function calculateHorizontalGap(array $class1, array $class2): int {
    $class1Right = $class1['x'] + $class1['width'];
    $class2Right = $class2['x'] + $class2['width'];
    
    if ($class1['x'] > $class2Right) {
        return $class1['x'] - $class2Right;
    } elseif ($class2['x'] > $class1Right) {
        return $class2['x'] - $class1Right;
    } else {
        return 0; // Overlapping horizontally
    }
}

/**
 * Helper method to calculate vertical gap between two classes
 */
function calculateVerticalGap(array $class1, array $class2): int {
    $class1Bottom = $class1['y'] + $class1['height'];
    $class2Bottom = $class2['y'] + $class2['height'];
    
    if ($class1['y'] > $class2Bottom) {
        return $class1['y'] - $class2Bottom;
    } elseif ($class2['y'] > $class1Bottom) {
        return $class2['y'] - $class1Bottom;
    } else {
        return 0; // Overlapping vertically
    }
}

/**
 * Helper method to determine if two classes are adjacent
 */
function areClassesAdjacent(array $class1, array $class2, int $threshold = 100): bool {
    $centerDistance = sqrt(
        pow(($class1['x'] + $class1['width']/2) - ($class2['x'] + $class2['width']/2), 2) +
        pow(($class1['y'] + $class1['height']/2) - ($class2['y'] + $class2['height']/2), 2)
    );
    
    return $centerDistance < $threshold;
}

/**
 * Property: Section Header Validation
 * Feature: class-diagram-improvement, Property: Section Header Validation
 * Validates: Requirements 1.4
 * 
 * For any functional area section, there should be appropriate section identification
 * through positioning, grouping, or visual cues
 */
test('property: section identification and organization', function () {
    $iterations = 25;
    
    for ($i = 0; $i < $iterations; $i++) {
        $diagramPath = base_path('class-diagram-ecommerce-pt-jsu.drawio');
        
        if (!file_exists($diagramPath)) {
            $this->fail('Class diagram file not found');
        }
        
        $xmlContent = file_get_contents($diagramPath);
        $xml = simplexml_load_string($xmlContent);
        
        // Property: Diagram should have logical groupings
        $classPositions = [];
        foreach ($xml->xpath('//mxCell[@value and contains(@style, "swimlane")]') as $cell) {
            $className = (string)$cell['value'];
            $geometry = $cell->mxGeometry;
            
            if ($geometry) {
                $classPositions[$className] = [
                    'x' => (int)$geometry['x'],
                    'y' => (int)$geometry['y']
                ];
            }
        }
        
        // Property: Related classes should be positioned near each other
        $relatedGroups = [
            'User_Group' => ['User', 'Admin', 'Customer', 'Staff'],
            'Product_Group' => ['Product', 'ProductPhoto'],
            'Order_Group' => ['Order', 'OrderItem'],
            'Stock_Group' => ['StockBatch', 'StockReport']
        ];
        
        foreach ($relatedGroups as $groupName => $classNames) {
            $groupClasses = [];
            foreach ($classNames as $className) {
                if (isset($classPositions[$className])) {
                    $groupClasses[$className] = $classPositions[$className];
                }
            }
            
            if (count($groupClasses) > 1) {
                // Calculate group cohesion (classes should be close to each other)
                $distances = [];
                $classArray = array_values($groupClasses);
                
                for ($j = 0; $j < count($classArray); $j++) {
                    for ($k = $j + 1; $k < count($classArray); $k++) {
                        $distance = sqrt(
                            pow($classArray[$j]['x'] - $classArray[$k]['x'], 2) +
                            pow($classArray[$j]['y'] - $classArray[$k]['y'], 2)
                        );
                        $distances[] = $distance;
                    }
                }
                
                if (!empty($distances)) {
                    $avgDistance = array_sum($distances) / count($distances);
                    
                    // Property: Related classes should be closer than 500px on average
                    expect($avgDistance)->toBeLessThan(500);
                }
            }
        }
        
        // Property: Diagram should have reasonable overall organization
        if (count($classPositions) > 0) {
            $xPositions = array_column($classPositions, 'x');
            $yPositions = array_column($classPositions, 'y');
            
            $xRange = max($xPositions) - min($xPositions);
            $yRange = max($yPositions) - min($yPositions);
            
            // Property: Diagram should use both horizontal and vertical space effectively
            expect($xRange)->toBeGreaterThan(200); // Should span reasonable width
            expect($yRange)->toBeGreaterThan(200); // Should span reasonable height
            
            // Property: Aspect ratio should be reasonable (not too narrow or too tall)
            $aspectRatio = $xRange / $yRange;
            expect($aspectRatio)->toBeGreaterThan(0.5)->toBeLessThan(4.0);
        }
    }
})->group('property-based');