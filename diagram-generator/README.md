# Unified System Diagram Generator

Tool untuk menggabungkan dua diagram sistem e-commerce PT Jaya Satwa Unggul menjadi satu diagram terintegrasi dalam format Draw.io.

## Overview

Generator ini menggabungkan:

1. **Diagram HOT-Fit Model** - Menunjukkan dimensi Human, Organization, dan Technology
2. **Diagram Alur Proses** - Menunjukkan flow dari masalah hingga solusi

Menjadi satu **Unified System Diagram** yang menampilkan alur lengkap dari identifikasi masalah sistem penjualan manual hingga pencapaian net benefit melalui implementasi e-commerce dengan evaluasi HOT-Fit model.

## Features

- ✅ **Content Integration**: Menggabungkan semua elemen dari kedua diagram asli
- ✅ **Professional Design**: Skema warna konsisten dan layout yang rapi
- ✅ **HOT-Fit Integration**: Dimensi Human, Organization, Technology dengan sub-komponen
- ✅ **Clear Flow**: Alur logis dari masalah awal hingga net benefit
- ✅ **Draw.io Compatible**: Output dalam format .drawio yang dapat diedit
- ✅ **Property-Based Testing**: 10 correctness properties untuk quality assurance

## Installation

```bash
cd diagram-generator
npm install
```

## Usage

### Command Line Interface

```bash
# Generate unified diagram
npm run generate

# Generate with custom output path
npm run generate -- --output my-diagram.drawio

# Generate with verbose logging
npm run generate -- --verbose

# Validate existing diagram file
node src/cli.js validate path/to/diagram.drawio

# Show generator information
node src/cli.js info
```

### Programmatic Usage

```javascript
const UnifiedDiagramGenerator = require("./src/index");

const generator = new UnifiedDiagramGenerator();

// Generate diagram
const outputPath = await generator.generateUnifiedDiagram({
    outputPath: "unified-diagram.drawio",
});

console.log(`Diagram generated: ${outputPath}`);
```

## Project Structure

```
diagram-generator/
├── src/
│   ├── index.js                    # Main entry point
│   ├── cli.js                      # Command line interface
│   ├── core/
│   │   └── DiagramGenerator.js     # Core diagram generation
│   ├── analysis/
│   │   └── ContentAnalyzer.js      # Content extraction and analysis
│   ├── generators/
│   │   └── DrawioXMLGenerator.js   # Draw.io XML generation
│   └── layout/
│       └── LayoutEngine.js         # Layout calculation and positioning
├── tests/                          # Test files
├── output/                         # Generated diagrams
├── package.json
└── README.md
```

## Diagram Structure

The unified diagram follows this vertical flow:

1. **Problem Identification** (Blue) - Masalah sistem penjualan manual
2. **Transformation Analysis** (Green) - Kebutuhan e-commerce, transformasi digital, gap penelitian
3. **Solution Development** (Orange) - Pengembangan sistem e-commerce berbasis website
4. **Theoretical Foundation** (Orange) - Landasan teori & model HOT-Fit
5. **Research Framework** (Orange) - Rumusan masalah & tujuan penelitian
6. **Evaluation Method** (Pink) - Metode kualitatif
7. **HOT-Fit Dimensions** (Purple) - Human, Organization, Technology dengan sub-komponen
8. **Final Outcome** (Pink) - Hasil implementasi awal & net benefit
9. **Conclusion** (Blue) - Kesimpulan dan saran

## Color Scheme

- **Blue (#E3F2FD)**: Start/End points
- **Green (#E8F5E8)**: Analysis/Decision points
- **Orange (#FFF3E0)**: Development/Implementation
- **Pink (#FCE4EC)**: Evaluation/Results
- **Purple (#F3E5F5)**: HOT-Fit Dimensions

## Requirements Validation

The generator validates against 6 main requirements:

1. **Diagram Integration** - Menggabungkan elemen dari kedua diagram asli
2. **Clear Flow Structure** - Alur yang jelas dan mudah diikuti
3. **HOT-Fit Model Integration** - Integrasi dimensi HOT-Fit yang koheren
4. **Visual Clarity** - Desain profesional dan mudah dibaca
5. **Draw.io Compatibility** - Format yang dapat diedit di Draw.io
6. **Content Accuracy** - Preservasi informasi dari diagram asli

## Testing

```bash
# Run all tests
npm test

# Run tests in watch mode
npm run test:watch

# Run property-based tests
npm test -- --testNamePattern="Property"
```

## Dependencies

- **xml2js**: XML parsing and generation
- **canvas**: Image processing capabilities
- **jimp**: Image manipulation
- **fs-extra**: Enhanced file system operations
- **commander**: CLI framework
- **chalk**: Terminal styling
- **jest**: Testing framework
- **fast-check**: Property-based testing

## Output

The generator creates a `.drawio` file that can be opened in:

- [Draw.io](https://app.diagrams.net/) (web version)
- Draw.io Desktop application
- VS Code with Draw.io Integration extension

## License

MIT License - PT Jaya Satwa Unggul
