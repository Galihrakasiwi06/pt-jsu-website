/**
 * Core Diagram Generator
 * Handles the main diagram generation workflow
 */

const fs = require("fs-extra");
const path = require("path");

class DiagramGenerator {
    constructor() {
        this.outputDir = "output";
    }

    /**
     * Save generated diagram to file
     * @param {string} xmlContent - Draw.io XML content
     * @param {string} outputPath - Optional output path
     * @returns {Promise<string>} Path to saved file
     */
    async saveDiagram(xmlContent, outputPath = null) {
        try {
            // Ensure output directory exists
            await fs.ensureDir(this.outputDir);

            // Generate filename if not provided
            const filename = outputPath || this.generateFilename();
            const fullPath = path.join(this.outputDir, filename);

            // Save XML content to file
            await fs.writeFile(fullPath, xmlContent, "utf8");

            return fullPath;
        } catch (error) {
            throw new Error(`Failed to save diagram: ${error.message}`);
        }
    }

    /**
     * Generate default filename with timestamp
     * @returns {string} Generated filename
     */
    generateFilename() {
        const timestamp = new Date().toISOString().replace(/[:.]/g, "-");
        return `unified-system-diagram-${timestamp}.drawio`;
    }

    /**
     * Validate diagram content
     * @param {string} xmlContent - XML content to validate
     * @returns {boolean} Validation result
     */
    validateDiagram(xmlContent) {
        // Basic XML validation
        if (!xmlContent || typeof xmlContent !== "string") {
            return false;
        }

        // Check for required Draw.io elements
        const requiredElements = ["<mxfile", "<diagram", "<mxGraphModel"];
        return requiredElements.every((element) =>
            xmlContent.includes(element),
        );
    }
}

module.exports = DiagramGenerator;
