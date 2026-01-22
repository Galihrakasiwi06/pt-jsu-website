#!/usr/bin/env node

/**
 * Command Line Interface for Unified System Diagram Generator
 */

const { Command } = require("commander");
const chalk = require("chalk");
const path = require("path");
const fs = require("fs-extra");
const UnifiedDiagramGenerator = require("./index");

const program = new Command();

program
    .name("unified-diagram-generator")
    .description(
        "Generate unified system diagram for PT Jaya Satwa Unggul e-commerce system",
    )
    .version("1.0.0");

program
    .command("generate")
    .description("Generate unified diagram from original diagrams")
    .option(
        "-o, --output <path>",
        "Output file path",
        "unified-system-diagram.drawio",
    )
    .option("-v, --verbose", "Enable verbose logging")
    .action(async (options) => {
        try {
            console.log(
                chalk.blue("🚀 Starting Unified System Diagram Generation"),
            );
            console.log(chalk.gray("====================================="));

            if (options.verbose) {
                console.log(chalk.gray(`Output path: ${options.output}`));
                console.log(chalk.gray(`Verbose mode: enabled`));
            }

            const generator = new UnifiedDiagramGenerator();

            console.log(chalk.yellow("📊 Analyzing original diagrams..."));
            const outputPath = await generator.generateUnifiedDiagram({
                outputPath: options.output,
                verbose: options.verbose,
            });

            console.log(chalk.green("✅ Diagram generated successfully!"));
            console.log(
                chalk.cyan(`📁 Output file: ${path.resolve(outputPath)}`),
            );

            // Display file info
            const stats = await fs.stat(outputPath);
            console.log(
                chalk.gray(
                    `📏 File size: ${(stats.size / 1024).toFixed(2)} KB`,
                ),
            );
            console.log(
                chalk.gray(`🕒 Generated at: ${new Date().toLocaleString()}`),
            );

            console.log(
                chalk.blue("\n🎉 You can now open the diagram in Draw.io!"),
            );
        } catch (error) {
            console.error(chalk.red("❌ Error generating diagram:"));
            console.error(chalk.red(error.message));

            if (options.verbose) {
                console.error(chalk.gray("\nStack trace:"));
                console.error(chalk.gray(error.stack));
            }

            process.exit(1);
        }
    });

program
    .command("validate")
    .description("Validate generated diagram file")
    .argument("<file>", "Path to diagram file to validate")
    .action(async (file) => {
        try {
            console.log(chalk.blue(`🔍 Validating diagram file: ${file}`));

            if (!(await fs.pathExists(file))) {
                throw new Error(`File not found: ${file}`);
            }

            const content = await fs.readFile(file, "utf8");

            // Basic validation
            const requiredElements = ["<mxfile", "<diagram", "<mxGraphModel"];
            const missingElements = requiredElements.filter(
                (element) => !content.includes(element),
            );

            if (missingElements.length > 0) {
                console.error(
                    chalk.red(
                        `❌ Invalid Draw.io file. Missing elements: ${missingElements.join(", ")}`,
                    ),
                );
                process.exit(1);
            }

            console.log(chalk.green("✅ Diagram file is valid!"));

            // Display file info
            const stats = await fs.stat(file);
            console.log(
                chalk.gray(
                    `📏 File size: ${(stats.size / 1024).toFixed(2)} KB`,
                ),
            );
            console.log(
                chalk.gray(`🕒 Last modified: ${stats.mtime.toLocaleString()}`),
            );
        } catch (error) {
            console.error(chalk.red("❌ Validation failed:"));
            console.error(chalk.red(error.message));
            process.exit(1);
        }
    });

program
    .command("info")
    .description("Display information about the diagram generator")
    .action(() => {
        console.log(chalk.blue("📋 Unified System Diagram Generator"));
        console.log(chalk.gray("==================================="));
        console.log(
            chalk.white(
                "Purpose: Generate unified diagram for PT Jaya Satwa Unggul e-commerce system",
            ),
        );
        console.log(
            chalk.white(
                "Combines: HOT-Fit model diagram + Process flow diagram",
            ),
        );
        console.log(chalk.white("Output: Draw.io compatible .drawio file"));
        console.log(chalk.gray("\nFeatures:"));
        console.log(
            chalk.white("• Content integration from both original diagrams"),
        );
        console.log(
            chalk.white("• Professional visual design with consistent colors"),
        );
        console.log(
            chalk.white(
                "• HOT-Fit dimensions (Human, Organization, Technology)",
            ),
        );
        console.log(
            chalk.white("• Complete process flow from problem to net benefit"),
        );
        console.log(chalk.white("• Editable Draw.io format output"));
        console.log(chalk.gray("\nRequirements validation:"));
        console.log(
            chalk.white("• 6 main requirements with 27 acceptance criteria"),
        );
        console.log(
            chalk.white("• 10 correctness properties for quality assurance"),
        );
        console.log(chalk.white("• Comprehensive testing strategy"));
    });

program
    .command("generate-erd")
    .description("Generate Entity Relationship Diagram for PT JSU website")
    .option("-o, --output <path>", "Output file path", "ERD-PT-JSU.drawio")
    .option("-v, --verbose", "Enable verbose logging")
    .action(async (options) => {
        try {
            console.log(chalk.blue("🗄️  Starting ERD Generation for PT JSU"));
            console.log(chalk.gray("====================================="));

            if (options.verbose) {
                console.log(chalk.gray(`Output path: ${options.output}`));
                console.log(chalk.gray(`Verbose mode: enabled`));
            }

            const ERDGenerator = require("./generators/ERDGenerator");
            const generator = new ERDGenerator();

            console.log(chalk.yellow("📊 Analyzing database structure..."));
            const xmlContent = generator.generateERD();

            console.log(chalk.yellow("💾 Saving ERD diagram..."));

            // Ensure output directory exists
            await fs.ensureDir("output");
            const fullPath = path.join("output", options.output);

            // Save XML content to file
            await fs.writeFile(fullPath, xmlContent, "utf8");

            console.log(chalk.green("✅ ERD generated successfully!"));
            console.log(
                chalk.cyan(`📁 Output file: ${path.resolve(fullPath)}`),
            );

            // Display file info
            const stats = await fs.stat(fullPath);
            console.log(
                chalk.gray(
                    `📏 File size: ${(stats.size / 1024).toFixed(2)} KB`,
                ),
            );
            console.log(
                chalk.gray(`🕒 Generated at: ${new Date().toLocaleString()}`),
            );

            console.log(
                chalk.blue("\n🎉 You can now open the ERD in Draw.io!"),
            );
            console.log(chalk.gray("The ERD includes:"));
            console.log(chalk.gray("• 13 database entities"));
            console.log(chalk.gray("• Complete attribute definitions"));
            console.log(chalk.gray("• Primary/Foreign key relationships"));
            console.log(chalk.gray("• Audit trails and logging tables"));
        } catch (error) {
            console.error(chalk.red("❌ Error generating ERD:"));
            console.error(chalk.red(error.message));

            if (options.verbose) {
                console.error(chalk.gray("\nStack trace:"));
                console.error(chalk.gray(error.stack));
            }

            process.exit(1);
        }
    });

// Handle unknown commands
program.on("command:*", () => {
    console.error(
        chalk.red("❌ Invalid command. Use --help to see available commands."),
    );
    process.exit(1);
});

// Parse command line arguments
program.parse();

// Show help if no command provided
if (!process.argv.slice(2).length) {
    program.outputHelp();
}
