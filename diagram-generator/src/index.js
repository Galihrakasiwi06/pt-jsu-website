/**
 * Unified System Diagram Generator
 * Main entry point for the diagram generation tool
 */

const DiagramGenerator = require("./core/DiagramGenerator");
const ContentAnalyzer = require("./analysis/ContentAnalyzer");
const CleanDrawioGenerator = require("./generators/CleanDrawioGenerator");
const LayoutEngine = require("./layout/LayoutEngine");

class UnifiedDiagramGenerator {
    constructor() {
        this.contentAnalyzer = new ContentAnalyzer();
        this.cleanGenerator = new CleanDrawioGenerator();
        this.layoutEngine = new LayoutEngine();
        this.diagramGenerator = new DiagramGenerator();
    }

    /**
     * Generate unified diagram from original diagrams
     * @param {Object} options - Generation options
     * @returns {Promise<string>} Path to generated diagram file
     */
    async generateUnifiedDiagram(options = {}) {
        try {
            console.log("Starting unified diagram generation...");

            // Generate clean, well-organized diagram
            const xmlContent = this.cleanGenerator.generateCleanDiagram();

            // Save final diagram
            const outputPath = await this.diagramGenerator.saveDiagram(
                xmlContent,
                options.outputPath,
            );

            console.log(
                `Unified diagram generated successfully: ${outputPath}`,
            );
            return outputPath;
        } catch (error) {
            console.error("Error generating unified diagram:", error);
            throw error;
        }
    }
}

module.exports = UnifiedDiagramGenerator;
