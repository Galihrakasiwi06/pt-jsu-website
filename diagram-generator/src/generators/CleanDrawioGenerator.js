/**
 * Clean Draw.io XML Generator
 * Generates a clean, well-organized Draw.io XML file with proper spacing
 */

class CleanDrawioGenerator {
    constructor() {
        this.cellId = 0;
    }

    /**
     * Generate a clean, well-organized Draw.io diagram
     * @returns {string} Valid Draw.io XML
     */
    generateCleanDiagram() {
        const elements = this.getCleanDiagramElements();
        return this.buildXML(elements);
    }

    /**
     * Get all diagram elements with clean, organized positioning
     * @returns {Array} Array of diagram elements
     */
    getCleanDiagramElements() {
        return [
            // 1. Problem Identification (Top)
            {
                id: "2",
                value: "Masalah Sistem Penjualan Manual\\n(Proses konvensional di PT JSU)",
                style: "ellipse;whiteSpace=wrap;html=1;fillColor=#E3F2FD;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 400,
                y: 50,
                width: 320,
                height: 90,
            },

            // 2. Transformation Analysis (Diamond)
            {
                id: "3",
                value: "Analisis Transformasi",
                style: "rhombus;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 460,
                y: 200,
                width: 200,
                height: 100,
            },

            // 3. Three branches - well spaced horizontally
            {
                id: "4",
                value: "Kebutuhan\\nE-commerce",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 200,
                y: 380,
                width: 160,
                height: 70,
            },
            {
                id: "5",
                value: "Transformasi\\nDigital",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 480,
                y: 380,
                width: 160,
                height: 70,
            },
            {
                id: "6",
                value: "Gap Penelitian\\nImplementasi Awal",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 760,
                y: 380,
                width: 160,
                height: 70,
            },

            // 4. Solution Development (Centered)
            {
                id: "7",
                value: "Pengembangan Sistem E-commerce\\nBerbasis Website",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 400,
                y: 530,
                width: 320,
                height: 90,
            },

            // 5. Theoretical Foundation
            {
                id: "8",
                value: "Landasan Teori & Model HOT-Fit",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 400,
                y: 700,
                width: 320,
                height: 90,
            },

            // 6. Research Framework
            {
                id: "9",
                value: "Rumusan Masalah & Tujuan Penelitian",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 400,
                y: 870,
                width: 320,
                height: 90,
            },

            // 7. Evaluation Method
            {
                id: "10",
                value: "Metode Kualitatif\\n(Wawancara, Observasi, Dokumentasi)",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FCE4EC;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 380,
                y: 1040,
                width: 360,
                height: 90,
            },

            // 8. HOT-Fit Dimensions - well spaced with larger boxes
            {
                id: "11",
                value: "Dimensi Human\\n\\n• Kemudahan Penggunaan\\n• Sikap & Persepsi\\n• Pelatihan SDM",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left;verticalAlign=top;spacingTop=10;spacingLeft=10",
                x: 150,
                y: 1210,
                width: 240,
                height: 140,
            },
            {
                id: "12",
                value: "Dimensi Organization\\n\\n• Dukungan Manajemen\\n• Kebijakan & SOP\\n• Struktur Organisasi",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left;verticalAlign=top;spacingTop=10;spacingLeft=10",
                x: 440,
                y: 1210,
                width: 240,
                height: 140,
            },
            {
                id: "13",
                value: "Dimensi Technology\\n\\n• Kualitas Sistem\\n• Keandalan & Keamanan\\n• Fitur (Stok, Laporan)",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left;verticalAlign=top;spacingTop=10;spacingLeft=10",
                x: 730,
                y: 1210,
                width: 240,
                height: 140,
            },

            // 9. Net Benefit - centered below HOT-Fit dimensions
            {
                id: "14",
                value: "Net Benefit\\n\\n• Efisiensi Operasional\\n• Peningkatan Penjualan\\n• Keberlanjutan Bisnis",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#C8E6C9;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1;align=left;verticalAlign=top;spacingTop=10;spacingLeft=10",
                x: 400,
                y: 1430,
                width: 320,
                height: 140,
            },

            // 10. Final Outcome
            {
                id: "15",
                value: "Hasil Implementasi Awal & Net Benefit",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FCE4EC;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 400,
                y: 1650,
                width: 320,
                height: 90,
            },

            // 11. Conclusion
            {
                id: "16",
                value: "Kesimpulan dan Saran",
                style: "ellipse;whiteSpace=wrap;html=1;fillColor=#E3F2FD;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 430,
                y: 1820,
                width: 260,
                height: 90,
            },
        ];
    }

    /**
     * Get clean connector definitions with proper routing
     * @returns {Array} Array of connectors
     */
    getCleanConnectors() {
        return [
            // Main flow
            { id: "17", source: "2", target: "3", style: "straight" }, // Problem → Analysis

            // Analysis to branches
            { id: "18", source: "3", target: "4", style: "curved" }, // Analysis → E-commerce
            { id: "19", source: "3", target: "5", style: "straight" }, // Analysis → Digital
            { id: "20", source: "3", target: "6", style: "curved" }, // Analysis → Gap

            // Branches converge to solution
            { id: "21", source: "4", target: "7", style: "curved" }, // E-commerce → Solution
            { id: "22", source: "5", target: "7", style: "straight" }, // Digital → Solution
            { id: "23", source: "6", target: "7", style: "curved" }, // Gap → Solution

            // Linear flow
            { id: "24", source: "7", target: "8", style: "straight" }, // Solution → Theory
            { id: "25", source: "8", target: "9", style: "straight" }, // Theory → Research
            { id: "26", source: "9", target: "10", style: "straight" }, // Research → Method

            // Method to HOT-Fit dimensions
            { id: "27", source: "10", target: "11", style: "curved" }, // Method → Human
            { id: "28", source: "10", target: "12", style: "straight" }, // Method → Organization
            { id: "29", source: "10", target: "13", style: "curved" }, // Method → Technology

            // HOT-Fit to Net Benefit
            { id: "30", source: "11", target: "14", style: "curved" }, // Human → Net Benefit
            { id: "31", source: "12", target: "14", style: "straight" }, // Organization → Net Benefit
            { id: "32", source: "13", target: "14", style: "curved" }, // Technology → Net Benefit

            // Final flow
            { id: "33", source: "14", target: "15", style: "straight" }, // Net Benefit → Outcome
            { id: "34", source: "15", target: "16", style: "straight" }, // Outcome → Conclusion
        ];
    }

    /**
     * Build complete XML structure with clean formatting
     * @param {Array} elements - Diagram elements
     * @returns {string} Complete XML
     */
    buildXML(elements) {
        const connectors = this.getCleanConnectors();

        let cellsXML = "";

        // Root cells
        cellsXML += '        <mxCell id="0" />\n';
        cellsXML += '        <mxCell id="1" parent="0" />\n';

        // Add elements
        elements.forEach((element) => {
            cellsXML += `        <mxCell id="${element.id}" value="${this.escapeXML(element.value)}" style="${element.style}" vertex="1" parent="1">\n`;
            cellsXML += `          <mxGeometry x="${element.x}" y="${element.y}" width="${element.width}" height="${element.height}" as="geometry" />\n`;
            cellsXML += "        </mxCell>\n";
        });

        // Add connectors with proper styling
        connectors.forEach((connector) => {
            const connectorStyle = this.getConnectorStyle(connector.style);
            cellsXML += `        <mxCell id="${connector.id}" value="" style="${connectorStyle}" edge="1" parent="1" source="${connector.source}" target="${connector.target}">\n`;
            cellsXML += '          <mxGeometry relative="1" as="geometry">\n';

            // Add waypoints for curved connectors to avoid overlap
            if (connector.style === "curved") {
                cellsXML += this.getWaypoints(
                    connector.source,
                    connector.target,
                );
            }

            cellsXML += "          </mxGeometry>\n";
            cellsXML += "        </mxCell>\n";
        });

        return `<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-01-20T06:30:00.000Z" agent="Clean Unified System Diagram Generator" version="22.1.16" etag="clean-generated">
  <diagram name="Unified System Diagram PT JSU - Clean Layout" id="unified-system-diagram-clean">
    <mxGraphModel dx="1422" dy="1900" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1200" pageHeight="1900" math="0" shadow="0">
      <root>
${cellsXML}      </root>
    </mxGraphModel>
  </diagram>
</mxfile>`;
    }

    /**
     * Get connector style based on type
     * @param {string} type - Connector type
     * @returns {string} Connector style
     */
    getConnectorStyle(type) {
        const baseStyle =
            "strokeColor=#1976D2;strokeWidth=2;endArrow=classic;html=1;";

        switch (type) {
            case "straight":
                return (
                    baseStyle +
                    "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto"
                );
            case "curved":
                return (
                    baseStyle +
                    "edgeStyle=orthogonalEdgeStyle;rounded=1;orthogonalLoop=1;jettySize=auto;curved=1"
                );
            default:
                return (
                    baseStyle +
                    "edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto"
                );
        }
    }

    /**
     * Get waypoints for curved connectors to avoid overlap
     * @param {string} source - Source element ID
     * @param {string} target - Target element ID
     * @returns {string} Waypoints XML
     */
    getWaypoints(source, target) {
        // Define waypoints for specific connections to avoid overlap
        const waypoints = {
            "3-4": '            <Array as="points">\n              <mxPoint x="460" y="340" />\n              <mxPoint x="280" y="340" />\n            </Array>\n',
            "3-6": '            <Array as="points">\n              <mxPoint x="660" y="340" />\n              <mxPoint x="840" y="340" />\n            </Array>\n',
            "4-7": '            <Array as="points">\n              <mxPoint x="280" y="490" />\n              <mxPoint x="460" y="490" />\n            </Array>\n',
            "6-7": '            <Array as="points">\n              <mxPoint x="840" y="490" />\n              <mxPoint x="660" y="490" />\n            </Array>\n',
            "10-11":
                '            <Array as="points">\n              <mxPoint x="560" y="1170" />\n              <mxPoint x="270" y="1170" />\n            </Array>\n',
            "10-13":
                '            <Array as="points">\n              <mxPoint x="560" y="1170" />\n              <mxPoint x="850" y="1170" />\n            </Array>\n',
            "11-14":
                '            <Array as="points">\n              <mxPoint x="270" y="1390" />\n              <mxPoint x="460" y="1390" />\n            </Array>\n',
            "13-14":
                '            <Array as="points">\n              <mxPoint x="850" y="1390" />\n              <mxPoint x="660" y="1390" />\n            </Array>\n',
        };

        const key = `${source}-${target}`;
        return waypoints[key] || "";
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

module.exports = CleanDrawioGenerator;
