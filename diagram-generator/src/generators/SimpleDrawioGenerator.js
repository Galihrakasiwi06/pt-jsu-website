/**
 * Simple Draw.io XML Generator
 * Generates a clean, working Draw.io XML file
 */

class SimpleDrawioGenerator {
    constructor() {
        this.cellId = 0;
    }

    /**
     * Generate a simple, working Draw.io diagram
     * @returns {string} Valid Draw.io XML
     */
    generateSimpleDiagram() {
        const elements = this.getUnifiedDiagramElements();
        return this.buildXML(elements);
    }

    /**
     * Get all diagram elements with proper positioning
     * @returns {Array} Array of diagram elements
     */
    getUnifiedDiagramElements() {
        return [
            // 1. Problem Identification
            {
                id: "2",
                value: "Masalah Sistem Penjualan Manual\\n(Proses konvensional di PT JSU)",
                style: "ellipse;whiteSpace=wrap;html=1;fillColor=#E3F2FD;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 300,
                y: 50,
                width: 300,
                height: 80,
            },

            // 2. Transformation Analysis
            {
                id: "3",
                value: "Analisis Transformasi",
                style: "rhombus;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 350,
                y: 180,
                width: 200,
                height: 80,
            },

            // 3. Three branches
            {
                id: "4",
                value: "Kebutuhan\\nE-commerce",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 100,
                y: 320,
                width: 150,
                height: 60,
            },
            {
                id: "5",
                value: "Transformasi\\nDigital",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 325,
                y: 320,
                width: 150,
                height: 60,
            },
            {
                id: "6",
                value: "Gap Penelitian\\nImplementasi Awal",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#E8F5E8;strokeColor=#1976D2;fontFamily=Arial;fontSize=11",
                x: 550,
                y: 320,
                width: 150,
                height: 60,
            },

            // 4. Solution Development
            {
                id: "7",
                value: "Pengembangan Sistem E-commerce\\nBerbasis Website",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 275,
                y: 450,
                width: 300,
                height: 80,
            },

            // 5. Theoretical Foundation
            {
                id: "8",
                value: "Landasan Teori & Model HOT-Fit",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 275,
                y: 580,
                width: 300,
                height: 80,
            },

            // 6. Research Framework
            {
                id: "9",
                value: "Rumusan Masalah & Tujuan Penelitian",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FFF3E0;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 275,
                y: 710,
                width: 300,
                height: 80,
            },

            // 7. Evaluation Method
            {
                id: "10",
                value: "Metode Kualitatif\\n(Wawancara, Observasi, Dokumentasi)",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FCE4EC;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 250,
                y: 840,
                width: 350,
                height: 80,
            },

            // 8. HOT-Fit Dimensions
            {
                id: "11",
                value: "Dimensi Human\\n• Kemudahan Penggunaan\\n• Sikap & Persepsi\\n• Pelatihan SDM",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left",
                x: 50,
                y: 980,
                width: 200,
                height: 100,
            },
            {
                id: "12",
                value: "Dimensi Organization\\n• Dukungan Manajemen\\n• Kebijakan & SOP\\n• Struktur Organisasi",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left",
                x: 300,
                y: 980,
                width: 200,
                height: 100,
            },
            {
                id: "13",
                value: "Dimensi Technology\\n• Kualitas Sistem\\n• Keandalan & Keamanan\\n• Fitur (Stok, Laporan)",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#F3E5F5;strokeColor=#1976D2;fontFamily=Arial;fontSize=11;align=left",
                x: 550,
                y: 980,
                width: 200,
                height: 100,
            },

            // 9. Net Benefit
            {
                id: "14",
                value: "Net Benefit\\n• Efisiensi Operasional\\n• Peningkatan Penjualan\\n• Keberlanjutan Bisnis",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#C8E6C9;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1;align=left",
                x: 275,
                y: 1130,
                width: 300,
                height: 100,
            },

            // 10. Final Outcome
            {
                id: "15",
                value: "Hasil Implementasi Awal & Net Benefit",
                style: "rounded=1;whiteSpace=wrap;html=1;fillColor=#FCE4EC;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 275,
                y: 1280,
                width: 300,
                height: 80,
            },

            // 11. Conclusion
            {
                id: "16",
                value: "Kesimpulan dan Saran",
                style: "ellipse;whiteSpace=wrap;html=1;fillColor=#E3F2FD;strokeColor=#1976D2;fontFamily=Arial;fontSize=12;fontStyle=1",
                x: 300,
                y: 1410,
                width: 250,
                height: 80,
            },
        ];
    }

    /**
     * Get connector definitions
     * @returns {Array} Array of connectors
     */
    getConnectors() {
        return [
            { id: "17", source: "2", target: "3" }, // Problem → Analysis
            { id: "18", source: "3", target: "4" }, // Analysis → E-commerce
            { id: "19", source: "3", target: "5" }, // Analysis → Digital
            { id: "20", source: "3", target: "6" }, // Analysis → Gap
            { id: "21", source: "4", target: "7" }, // E-commerce → Solution
            { id: "22", source: "5", target: "7" }, // Digital → Solution
            { id: "23", source: "6", target: "7" }, // Gap → Solution
            { id: "24", source: "7", target: "8" }, // Solution → Theory
            { id: "25", source: "8", target: "9" }, // Theory → Research
            { id: "26", source: "9", target: "10" }, // Research → Method
            { id: "27", source: "10", target: "11" }, // Method → Human
            { id: "28", source: "10", target: "12" }, // Method → Organization
            { id: "29", source: "10", target: "13" }, // Method → Technology
            { id: "30", source: "11", target: "14" }, // Human → Net Benefit
            { id: "31", source: "12", target: "14" }, // Organization → Net Benefit
            { id: "32", source: "13", target: "14" }, // Technology → Net Benefit
            { id: "33", source: "14", target: "15" }, // Net Benefit → Outcome
            { id: "34", source: "15", target: "16" }, // Outcome → Conclusion
        ];
    }

    /**
     * Build complete XML structure
     * @param {Array} elements - Diagram elements
     * @returns {string} Complete XML
     */
    buildXML(elements) {
        const connectors = this.getConnectors();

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

        // Add connectors
        connectors.forEach((connector) => {
            cellsXML += `        <mxCell id="${connector.id}" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;strokeColor=#1976D2;strokeWidth=2;endArrow=classic" edge="1" parent="1" source="${connector.source}" target="${connector.target}">\n`;
            cellsXML += '          <mxGeometry relative="1" as="geometry" />\n';
            cellsXML += "        </mxCell>\n";
        });

        return `<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-01-20T06:15:00.000Z" agent="Unified System Diagram Generator" version="22.1.16" etag="generated">
  <diagram name="Unified System Diagram PT JSU" id="unified-system-diagram">
    <mxGraphModel dx="1422" dy="1600" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1600" math="0" shadow="0">
      <root>
${cellsXML}      </root>
    </mxGraphModel>
  </diagram>
</mxfile>`;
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

module.exports = SimpleDrawioGenerator;
