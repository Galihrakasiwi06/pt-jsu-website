/**
 * Draw.io XML Generator
 * Generates valid Draw.io XML format from diagram content
 */

class DrawioXMLGenerator {
    constructor() {
        this.cellId = 0;
        this.layers = [];
    }

    /**
     * Generate Draw.io XML from layout data
     * @param {Object} layout - Layout data with positioned elements
     * @returns {Promise<string>} Generated XML content
     */
    async generateXML(layout) {
        try {
            this.resetCounters();

            const cells = this.generateCells(layout);
            const layers = this.generateLayers();

            return this.buildXMLStructure(cells, layers);
        } catch (error) {
            throw new Error(`XML generation failed: ${error.message}`);
        }
    }

    /**
     * Reset internal counters
     */
    resetCounters() {
        this.cellId = 0;
        this.layers = [];
    }

    /**
     * Generate cells from layout data
     * @param {Object} layout - Layout data
     * @returns {Array} Array of cell objects
     */
    generateCells(layout) {
        const cells = [];

        // Add root cells
        cells.push(this.createRootCell());
        cells.push(this.createParentCell());

        // Generate cells for each layer
        layout.layers.forEach((layer) => {
            const layerCells = this.generateLayerCells(layer);
            cells.push(...layerCells);
        });

        // Generate connectors
        const connectors = this.generateConnectors(layout.layers);
        cells.push(...connectors);

        return cells;
    }

    /**
     * Generate cells for a specific layer
     * @param {Object} layer - Layer data
     * @returns {Array} Array of cell objects for the layer
     */
    generateLayerCells(layer) {
        const cells = [];

        switch (layer.type) {
            case "start":
            case "end":
                cells.push(this.createEllipseCell(layer));
                break;
            case "decision":
                cells.push(this.createDecisionCell(layer));
                if (layer.branches) {
                    layer.branches.forEach((branch) => {
                        cells.push(
                            this.createRectangleCell({
                                ...layer,
                                title: branch,
                                id: `${layer.id}-${branch.toLowerCase().replace(/\s+/g, "-")}`,
                            }),
                        );
                    });
                }
                break;
            case "hotfit":
                cells.push(...this.createHotFitCells(layer));
                break;
            default:
                cells.push(this.createRectangleCell(layer));
                break;
        }

        return cells;
    }

    /**
     * Create HOT-Fit dimension cells
     * @param {Object} layer - HOT-Fit layer data
     * @returns {Array} Array of HOT-Fit cells
     */
    createHotFitCells(layer) {
        const cells = [];

        // Create main dimensions
        Object.entries(layer.dimensions).forEach(([key, dimension]) => {
            const dimensionCell = this.createRectangleCell({
                id: `hotfit-${key}`,
                title: dimension.title,
                color: layer.color,
                position: this.calculateHotFitPosition(key),
            });
            cells.push(dimensionCell);

            // Create sub-components
            dimension.subComponents.forEach((subComponent, index) => {
                cells.push(
                    this.createSubComponentCell({
                        id: `hotfit-${key}-sub-${index}`,
                        title: subComponent,
                        parentId: `hotfit-${key}`,
                        position: this.calculateSubComponentPosition(
                            key,
                            index,
                        ),
                    }),
                );
            });
        });

        // Create Net Benefit cell
        if (layer.netBenefit) {
            const netBenefitCell = this.createRectangleCell({
                id: "hotfit-netbenefit",
                title: layer.netBenefit.title,
                color: "#C8E6C9",
                position: this.calculateNetBenefitPosition(),
            });
            cells.push(netBenefitCell);

            // Add Net Benefit sub-components
            layer.netBenefit.subComponents.forEach((subComponent, index) => {
                cells.push(
                    this.createSubComponentCell({
                        id: `hotfit-netbenefit-sub-${index}`,
                        title: subComponent,
                        parentId: "hotfit-netbenefit",
                        position: this.calculateSubComponentPosition(
                            "netbenefit",
                            index,
                        ),
                    }),
                );
            });
        }

        return cells;
    }

    /**
     * Create root cell
     * @returns {Object} Root cell object
     */
    createRootCell() {
        return {
            id: this.getNextId(),
            value: "",
            style: "",
            vertex: 1,
            parent: 0,
        };
    }

    /**
     * Create parent cell
     * @returns {Object} Parent cell object
     */
    createParentCell() {
        return {
            id: this.getNextId(),
            value: "",
            style: "",
            vertex: 1,
            parent: 0,
        };
    }

    /**
     * Create rectangle cell
     * @param {Object} data - Cell data
     * @returns {Object} Rectangle cell object
     */
    createRectangleCell(data) {
        const style = this.buildRectangleStyle(data.color || "#FFFFFF");

        return {
            id: this.getNextId(),
            value: this.escapeXML(data.title),
            style: style,
            vertex: 1,
            parent: 1,
            geometry: {
                x: data.position?.x || 0,
                y: data.position?.y || 0,
                width: data.size?.width || 200,
                height: data.size?.height || 60,
            },
        };
    }

    /**
     * Create ellipse cell
     * @param {Object} data - Cell data
     * @returns {Object} Ellipse cell object
     */
    createEllipseCell(data) {
        const style = this.buildEllipseStyle(data.color || "#E3F2FD");

        return {
            id: this.getNextId(),
            value: this.escapeXML(data.title),
            style: style,
            vertex: 1,
            parent: 1,
            geometry: {
                x: data.position?.x || 0,
                y: data.position?.y || 0,
                width: data.size?.width || 200,
                height: data.size?.height || 60,
            },
        };
    }

    /**
     * Create decision cell (diamond shape)
     * @param {Object} data - Cell data
     * @returns {Object} Decision cell object
     */
    createDecisionCell(data) {
        const style = this.buildDiamondStyle(data.color || "#E8F5E8");

        return {
            id: this.getNextId(),
            value: this.escapeXML(data.title),
            style: style,
            vertex: 1,
            parent: 1,
            geometry: {
                x: data.position?.x || 0,
                y: data.position?.y || 0,
                width: data.size?.width || 150,
                height: data.size?.height || 80,
            },
        };
    }

    /**
     * Create sub-component cell
     * @param {Object} data - Sub-component data
     * @returns {Object} Sub-component cell object
     */
    createSubComponentCell(data) {
        const style = this.buildSubComponentStyle();

        return {
            id: this.getNextId(),
            value: this.escapeXML(data.title),
            style: style,
            vertex: 1,
            parent: 1,
            geometry: {
                x: data.position?.x || 0,
                y: data.position?.y || 0,
                width: 150,
                height: 30,
            },
        };
    }

    /**
     * Build rectangle style
     * @param {string} fillColor - Fill color
     * @returns {string} Style string
     */
    buildRectangleStyle(fillColor) {
        return `rounded=1;whiteSpace=wrap;html=1;fillColor=${fillColor};strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1`;
    }

    /**
     * Build ellipse style
     * @param {string} fillColor - Fill color
     * @returns {string} Style string
     */
    buildEllipseStyle(fillColor) {
        return `ellipse;whiteSpace=wrap;html=1;fillColor=${fillColor};strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1`;
    }

    /**
     * Build diamond style
     * @param {string} fillColor - Fill color
     * @returns {string} Style string
     */
    buildDiamondStyle(fillColor) {
        return `rhombus;whiteSpace=wrap;html=1;fillColor=${fillColor};strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1`;
    }

    /**
     * Build sub-component style
     * @returns {string} Style string
     */
    buildSubComponentStyle() {
        return `rounded=0;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#757575;fontFamily=Arial;fontSize=10;fontStyle=0`;
    }

    /**
     * Generate connectors between cells
     * @param {Array} layers - Layer data
     * @returns {Array} Array of connector cells
     */
    generateConnectors(layers) {
        const connectors = [];

        // Create connectors between sequential layers using actual cell IDs
        for (let i = 0; i < layers.length - 1; i++) {
            const sourceId = i + 2; // Start from cell id 2 (after root and parent)
            const targetId = i + 3; // Next cell

            connectors.push(
                this.createConnector(sourceId.toString(), targetId.toString()),
            );
        }

        return connectors;
    }

    /**
     * Create connector cell
     * @param {string} sourceId - Source cell ID
     * @param {string} targetId - Target cell ID
     * @returns {Object} Connector cell object
     */
    createConnector(sourceId, targetId) {
        return {
            id: this.getNextId(),
            value: "",
            style: "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#1976D2;strokeWidth=2;endArrow=classic",
            edge: 1,
            parent: 1,
            source: sourceId,
            target: targetId,
        };
    }

    /**
     * Calculate HOT-Fit dimension position
     * @param {string} dimension - Dimension key
     * @returns {Object} Position coordinates
     */
    calculateHotFitPosition(dimension) {
        const positions = {
            human: { x: 100, y: 800 },
            organization: { x: 300, y: 800 },
            technology: { x: 500, y: 800 },
        };

        return positions[dimension] || { x: 0, y: 0 };
    }

    /**
     * Calculate sub-component position
     * @param {string} parent - Parent dimension
     * @param {number} index - Sub-component index
     * @returns {Object} Position coordinates
     */
    calculateSubComponentPosition(parent, index) {
        const basePositions = {
            human: { x: 100, y: 870 },
            organization: { x: 300, y: 870 },
            technology: { x: 500, y: 870 },
            netbenefit: { x: 350, y: 970 },
        };

        const base = basePositions[parent] || { x: 0, y: 0 };
        return {
            x: base.x,
            y: base.y + index * 35,
        };
    }

    /**
     * Calculate Net Benefit position
     * @returns {Object} Position coordinates
     */
    calculateNetBenefitPosition() {
        return { x: 350, y: 900 };
    }

    /**
     * Generate layers for Draw.io
     * @returns {Array} Array of layer objects
     */
    generateLayers() {
        return [
            {
                id: "layer-main",
                name: "Main Flow",
                visible: true,
                locked: false,
            },
            {
                id: "layer-hotfit",
                name: "HOT-Fit Dimensions",
                visible: true,
                locked: false,
            },
        ];
    }

    /**
     * Build complete XML structure
     * @param {Array} cells - Array of cells
     * @returns {string} Complete XML content
     */
    buildXMLStructure(cells) {
        const cellsXML = cells
            .map((cell) => this.cellToXML(cell))
            .join("\n    ");

        return `<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2024-01-20T00:00:00.000Z" agent="Unified System Diagram Generator" version="22.1.16" etag="generated">
  <diagram name="Unified System Diagram" id="unified-system-diagram">
    <mxGraphModel dx="1422" dy="794" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">
      <root>
        ${cellsXML}
      </root>
    </mxGraphModel>
  </diagram>
</mxfile>`;
    }

    /**
     * Convert cell object to XML
     * @param {Object} cell - Cell object
     * @returns {string} XML representation of cell
     */
    cellToXML(cell) {
        let xml = `<mxCell id="${cell.id}" value="${cell.value || ""}" style="${cell.style || ""}"`;

        if (cell.vertex) xml += ` vertex="1"`;
        if (cell.edge) xml += ` edge="1"`;
        if (cell.parent) xml += ` parent="${cell.parent}"`;
        if (cell.source) xml += ` source="${cell.source}"`;
        if (cell.target) xml += ` target="${cell.target}"`;

        if (cell.geometry) {
            xml += `>\n          <mxGeometry x="${cell.geometry.x}" y="${cell.geometry.y}" width="${cell.geometry.width}" height="${cell.geometry.height}" as="geometry" />\n        </mxCell>`;
        } else {
            xml += " />";
        }

        return xml;
    }

    /**
     * Get next available cell ID
     * @returns {string} Next cell ID
     */
    getNextId() {
        return (this.cellId++).toString();
    }

    /**
     * Escape XML special characters
     * @param {string} text - Text to escape
     * @returns {string} Escaped text
     */
    escapeXML(text) {
        if (!text) return "";

        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }
}

module.exports = DrawioXMLGenerator;
