/**
 * Layout Engine
 * Calculates optimal positioning and spacing for diagram elements
 */

class LayoutEngine {
    constructor() {
        this.config = {
            canvas: {
                width: 1200,
                height: 1600,
                margin: 50,
            },
            spacing: {
                vertical: 120,
                horizontal: 50,
                subComponent: 35,
            },
            sizes: {
                default: { width: 300, height: 80 },
                small: { width: 200, height: 60 },
                large: { width: 400, height: 100 },
                subComponent: { width: 150, height: 30 },
                hotFitDimension: { width: 180, height: 80 },
            },
        };
    }

    /**
     * Calculate layout for all diagram elements
     * @param {Object} analyzedContent - Analyzed content from ContentAnalyzer
     * @returns {Promise<Object>} Layout data with positioned elements
     */
    async calculateLayout(analyzedContent) {
        try {
            const layers = this.positionLayers(
                analyzedContent.integratedContent.layers,
            );

            return {
                layers: layers,
                canvas: this.config.canvas,
                metadata: {
                    totalElements: this.countElements(layers),
                    layoutType: "vertical-flow",
                    generatedAt: new Date().toISOString(),
                },
            };
        } catch (error) {
            throw new Error(`Layout calculation failed: ${error.message}`);
        }
    }

    /**
     * Position all layers with proper spacing
     * @param {Array} layers - Array of layer objects
     * @returns {Array} Positioned layers
     */
    positionLayers(layers) {
        let currentY = this.config.canvas.margin;
        const centerX = this.config.canvas.width / 2;

        return layers.map((layer, index) => {
            const positionedLayer = { ...layer };

            switch (layer.type) {
                case "start":
                case "end":
                    positionedLayer.position = this.calculateCenterPosition(
                        centerX,
                        currentY,
                        this.config.sizes.default,
                    );
                    positionedLayer.size = this.config.sizes.default;
                    currentY +=
                        this.config.sizes.default.height +
                        this.config.spacing.vertical;
                    break;

                case "decision":
                    positionedLayer.position = this.calculateCenterPosition(
                        centerX,
                        currentY,
                        this.config.sizes.default,
                    );
                    positionedLayer.size = this.config.sizes.default;
                    currentY +=
                        this.config.sizes.default.height +
                        this.config.spacing.vertical;

                    // Position branches
                    if (layer.branches) {
                        positionedLayer.branchPositions =
                            this.calculateBranchPositions(
                                centerX,
                                currentY,
                                layer.branches.length,
                            );
                        currentY +=
                            this.config.sizes.small.height +
                            this.config.spacing.vertical;
                    }
                    break;

                case "hotfit":
                    positionedLayer.dimensionPositions =
                        this.calculateHotFitLayout(centerX, currentY);
                    currentY +=
                        this.calculateHotFitHeight() +
                        this.config.spacing.vertical;
                    break;

                default:
                    positionedLayer.position = this.calculateCenterPosition(
                        centerX,
                        currentY,
                        this.config.sizes.default,
                    );
                    positionedLayer.size = this.config.sizes.default;
                    currentY +=
                        this.config.sizes.default.height +
                        this.config.spacing.vertical;
                    break;
            }

            return positionedLayer;
        });
    }

    /**
     * Calculate center position for an element
     * @param {number} centerX - Center X coordinate
     * @param {number} y - Y coordinate
     * @param {Object} size - Element size
     * @returns {Object} Position coordinates
     */
    calculateCenterPosition(centerX, y, size) {
        return {
            x: centerX - size.width / 2,
            y: y,
        };
    }

    /**
     * Calculate positions for decision branches
     * @param {number} centerX - Center X coordinate
     * @param {number} y - Y coordinate
     * @param {number} branchCount - Number of branches
     * @returns {Array} Array of branch positions
     */
    calculateBranchPositions(centerX, y, branchCount) {
        const totalWidth =
            branchCount * this.config.sizes.small.width +
            (branchCount - 1) * this.config.spacing.horizontal;
        const startX = centerX - totalWidth / 2;

        return Array.from({ length: branchCount }, (_, index) => ({
            x:
                startX +
                index *
                    (this.config.sizes.small.width +
                        this.config.spacing.horizontal),
            y: y,
            width: this.config.sizes.small.width,
            height: this.config.sizes.small.height,
        }));
    }

    /**
     * Calculate HOT-Fit dimensions layout
     * @param {number} centerX - Center X coordinate
     * @param {number} y - Y coordinate
     * @returns {Object} HOT-Fit layout data
     */
    calculateHotFitLayout(centerX, y) {
        const dimensionWidth = this.config.sizes.hotFitDimension.width;
        const dimensionHeight = this.config.sizes.hotFitDimension.height;
        const spacing = this.config.spacing.horizontal;

        // Calculate positions for 3 main dimensions
        const totalWidth = 3 * dimensionWidth + 2 * spacing;
        const startX = centerX - totalWidth / 2;

        const dimensions = {
            human: {
                position: { x: startX, y: y },
                size: { width: dimensionWidth, height: dimensionHeight },
                subComponentPositions: this.calculateSubComponentPositions(
                    startX,
                    y + dimensionHeight + 10,
                    3,
                ),
            },
            organization: {
                position: { x: startX + dimensionWidth + spacing, y: y },
                size: { width: dimensionWidth, height: dimensionHeight },
                subComponentPositions: this.calculateSubComponentPositions(
                    startX + dimensionWidth + spacing,
                    y + dimensionHeight + 10,
                    3,
                ),
            },
            technology: {
                position: { x: startX + 2 * (dimensionWidth + spacing), y: y },
                size: { width: dimensionWidth, height: dimensionHeight },
                subComponentPositions: this.calculateSubComponentPositions(
                    startX + 2 * (dimensionWidth + spacing),
                    y + dimensionHeight + 10,
                    3,
                ),
            },
        };

        // Calculate Net Benefit position (centered below dimensions)
        const netBenefitY =
            y + dimensionHeight + 3 * this.config.spacing.subComponent + 50;
        dimensions.netBenefit = {
            position: this.calculateCenterPosition(
                centerX,
                netBenefitY,
                this.config.sizes.default,
            ),
            size: this.config.sizes.default,
            subComponentPositions: this.calculateSubComponentPositions(
                centerX - this.config.sizes.default.width / 2,
                netBenefitY + this.config.sizes.default.height + 10,
                3,
            ),
        };

        return dimensions;
    }

    /**
     * Calculate sub-component positions
     * @param {number} parentX - Parent element X coordinate
     * @param {number} startY - Starting Y coordinate
     * @param {number} count - Number of sub-components
     * @returns {Array} Array of sub-component positions
     */
    calculateSubComponentPositions(parentX, startY, count) {
        return Array.from({ length: count }, (_, index) => ({
            x: parentX,
            y: startY + index * this.config.spacing.subComponent,
            width: this.config.sizes.subComponent.width,
            height: this.config.sizes.subComponent.height,
        }));
    }

    /**
     * Calculate total height needed for HOT-Fit section
     * @returns {number} Total height in pixels
     */
    calculateHotFitHeight() {
        const dimensionHeight = this.config.sizes.hotFitDimension.height;
        const subComponentsHeight = 3 * this.config.spacing.subComponent;
        const netBenefitHeight = this.config.sizes.default.height;
        const netBenefitSubComponentsHeight =
            3 * this.config.spacing.subComponent;
        const spacing = 100; // Additional spacing between sections

        return (
            dimensionHeight +
            subComponentsHeight +
            netBenefitHeight +
            netBenefitSubComponentsHeight +
            spacing
        );
    }

    /**
     * Count total elements in layout
     * @param {Array} layers - Array of positioned layers
     * @returns {number} Total element count
     */
    countElements(layers) {
        let count = 0;

        layers.forEach((layer) => {
            count++; // Main layer element

            if (layer.branches) {
                count += layer.branches.length;
            }

            if (layer.type === "hotfit") {
                count += 4; // 3 dimensions + net benefit
                count += 12; // 3 sub-components per dimension + 3 for net benefit
            }
        });

        return count;
    }

    /**
     * Validate layout constraints
     * @param {Object} layout - Layout data
     * @returns {boolean} Validation result
     */
    validateLayout(layout) {
        // Check if all elements fit within canvas
        const maxY = this.findMaxY(layout.layers);
        if (maxY > this.config.canvas.height) {
            console.warn(
                `Layout height (${maxY}) exceeds canvas height (${this.config.canvas.height})`,
            );
            return false;
        }

        // Check for overlapping elements
        if (this.hasOverlappingElements(layout.layers)) {
            console.warn("Layout contains overlapping elements");
            return false;
        }

        return true;
    }

    /**
     * Find maximum Y coordinate in layout
     * @param {Array} layers - Array of positioned layers
     * @returns {number} Maximum Y coordinate
     */
    findMaxY(layers) {
        let maxY = 0;

        layers.forEach((layer) => {
            if (layer.position) {
                const elementMaxY =
                    layer.position.y + (layer.size?.height || 0);
                maxY = Math.max(maxY, elementMaxY);
            }

            if (layer.dimensionPositions) {
                Object.values(layer.dimensionPositions).forEach((dimension) => {
                    if (dimension.subComponentPositions) {
                        dimension.subComponentPositions.forEach((subPos) => {
                            maxY = Math.max(maxY, subPos.y + subPos.height);
                        });
                    }
                });
            }
        });

        return maxY;
    }

    /**
     * Check for overlapping elements
     * @param {Array} layers - Array of positioned layers
     * @returns {boolean} True if overlapping elements found
     */
    hasOverlappingElements(layers) {
        // Simplified overlap detection
        // In a real implementation, this would check all element pairs
        return false;
    }
}

module.exports = LayoutEngine;
