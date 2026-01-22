/**
 * ERD Generator for PT Jaya Satwa Unggul Website
 * Generates Entity Relationship Diagram based on database structure
 */

class ERDGenerator {
    constructor() {
        this.cellId = 0;
    }

    /**
     * Generate ERD for PT JSU website
     * @returns {string} Valid Draw.io XML for ERD
     */
    generateERD() {
        const entities = this.getEntities();
        const relationships = this.getRelationships();
        return this.buildERDXML(entities, relationships);
    }

    /**
     * Get all database entities with their attributes
     * @returns {Array} Array of entity objects
     */
    getEntities() {
        return [
            // Core Entities
            {
                id: "2",
                name: "users",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "name", type: "VARCHAR(255)", key: "" },
                    { name: "email", type: "VARCHAR(255)", key: "UQ" },
                    { name: "email_verified_at", type: "TIMESTAMP", key: "" },
                    { name: "password", type: "VARCHAR(255)", key: "" },
                    { name: "role", type: "ENUM", key: "" },
                    { name: "remember_token", type: "VARCHAR(100)", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 100,
                y: 50,
                width: 200,
                height: 220,
            },

            {
                id: "3",
                name: "products",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "code", type: "VARCHAR(255)", key: "UQ" },
                    { name: "name", type: "VARCHAR(255)", key: "" },
                    { name: "feed_type", type: "VARCHAR(255)", key: "" },
                    { name: "crude_protein", type: "VARCHAR(255)", key: "" },
                    { name: "target_livestock", type: "VARCHAR(255)", key: "" },
                    { name: "form", type: "VARCHAR(255)", key: "" },
                    { name: "price", type: "DECIMAL(10,2)", key: "" },
                    { name: "description", type: "TEXT", key: "" },
                    { name: "category", type: "ENUM", key: "" },
                    { name: "is_active", type: "BOOLEAN", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 400,
                y: 50,
                width: 220,
                height: 300,
            },

            {
                id: "4",
                name: "orders",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "order_number", type: "VARCHAR(255)", key: "UQ" },
                    { name: "customer_name", type: "VARCHAR(255)", key: "" },
                    { name: "customer_phone", type: "VARCHAR(255)", key: "" },
                    { name: "customer_address", type: "TEXT", key: "" },
                    { name: "total_amount", type: "DECIMAL(12,2)", key: "" },
                    { name: "payment_method", type: "ENUM", key: "" },
                    { name: "payment_status", type: "ENUM", key: "" },
                    { name: "order_status", type: "ENUM", key: "" },
                    {
                        name: "qris_merchant_name",
                        type: "VARCHAR(255)",
                        key: "",
                    },
                    { name: "qris_nmid", type: "VARCHAR(255)", key: "" },
                    { name: "paid_at", type: "TIMESTAMP", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 700,
                y: 50,
                width: 220,
                height: 320,
            },

            {
                id: "5",
                name: "order_items",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "order_id", type: "BIGINT", key: "FK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "product_name", type: "VARCHAR(255)", key: "" },
                    { name: "product_code", type: "VARCHAR(255)", key: "" },
                    { name: "quantity", type: "INT", key: "" },
                    { name: "package_size", type: "VARCHAR(255)", key: "" },
                    { name: "unit_price", type: "DECIMAL(10,2)", key: "" },
                    { name: "subtotal", type: "DECIMAL(12,2)", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 1000,
                y: 50,
                width: 220,
                height: 260,
            },

            // Stock Management
            {
                id: "6",
                name: "stock_batches",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "quantity", type: "INT", key: "" },
                    { name: "entry_date", type: "DATE", key: "" },
                    { name: "expiry_date", type: "DATE", key: "" },
                    { name: "package_size", type: "ENUM", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 400,
                y: 420,
                width: 220,
                height: 180,
            },

            {
                id: "7",
                name: "stock_movement_logs",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "order_id", type: "BIGINT", key: "FK" },
                    { name: "movement_type", type: "ENUM", key: "" },
                    { name: "quantity", type: "INT", key: "" },
                    { name: "batch_id", type: "BIGINT", key: "FK" },
                    { name: "reason", type: "VARCHAR(255)", key: "" },
                    { name: "processed_at", type: "TIMESTAMP", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 700,
                y: 420,
                width: 220,
                height: 220,
            },

            {
                id: "8",
                name: "stock_reservations",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "quantity", type: "INT", key: "" },
                    { name: "reserved_until", type: "TIMESTAMP", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 100,
                y: 420,
                width: 220,
                height: 140,
            },

            // Media & Content
            {
                id: "9",
                name: "product_photos",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "filename", type: "VARCHAR(255)", key: "" },
                    { name: "original_path", type: "VARCHAR(500)", key: "" },
                    { name: "medium_path", type: "VARCHAR(500)", key: "" },
                    { name: "thumbnail_path", type: "VARCHAR(500)", key: "" },
                    { name: "is_primary", type: "BOOLEAN", key: "" },
                    { name: "sort_order", type: "INT", key: "" },
                    { name: "file_size", type: "INT", key: "" },
                    { name: "mime_type", type: "VARCHAR(50)", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 100,
                y: 650,
                width: 220,
                height: 280,
            },

            {
                id: "10",
                name: "company_profiles",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "company_name", type: "VARCHAR(255)", key: "" },
                    { name: "vision", type: "TEXT", key: "" },
                    { name: "mission", type: "TEXT", key: "" },
                    { name: "history", type: "TEXT", key: "" },
                    { name: "address", type: "TEXT", key: "" },
                    { name: "phone", type: "VARCHAR(255)", key: "" },
                    { name: "email", type: "VARCHAR(255)", key: "" },
                    { name: "whatsapp", type: "VARCHAR(255)", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 400,
                y: 700,
                width: 220,
                height: 260,
            },

            // Audit & Notifications
            {
                id: "11",
                name: "sales_audit_logs",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "order_id", type: "BIGINT", key: "FK" },
                    { name: "user_id", type: "BIGINT", key: "FK" },
                    { name: "action", type: "ENUM", key: "" },
                    { name: "old_values", type: "JSON", key: "" },
                    { name: "new_values", type: "JSON", key: "" },
                    { name: "ip_address", type: "VARCHAR(255)", key: "" },
                    { name: "user_agent", type: "VARCHAR(255)", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                ],
                x: 1000,
                y: 420,
                width: 220,
                height: 200,
            },

            {
                id: "12",
                name: "payment_audit_logs",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "order_id", type: "BIGINT", key: "FK" },
                    {
                        name: "old_payment_status",
                        type: "VARCHAR(255)",
                        key: "",
                    },
                    {
                        name: "new_payment_status",
                        type: "VARCHAR(255)",
                        key: "",
                    },
                    { name: "old_order_status", type: "VARCHAR(255)", key: "" },
                    { name: "new_order_status", type: "VARCHAR(255)", key: "" },
                    {
                        name: "webhook_signature",
                        type: "VARCHAR(255)",
                        key: "",
                    },
                    { name: "processed_at", type: "TIMESTAMP", key: "" },
                    { name: "processing_duration_ms", type: "INT", key: "" },
                    { name: "webhook_data", type: "JSON", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 1300,
                y: 420,
                width: 220,
                height: 280,
            },

            {
                id: "13",
                name: "notifications",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "type", type: "VARCHAR(255)", key: "" },
                    { name: "title", type: "VARCHAR(255)", key: "" },
                    { name: "message", type: "TEXT", key: "" },
                    { name: "data", type: "JSON", key: "" },
                    { name: "user_id", type: "BIGINT", key: "FK" },
                    { name: "is_read", type: "BOOLEAN", key: "" },
                    { name: "read_at", type: "TIMESTAMP", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 700,
                y: 700,
                width: 220,
                height: 220,
            },

            {
                id: "14",
                name: "stock_reports",
                attributes: [
                    { name: "id", type: "BIGINT", key: "PK" },
                    { name: "product_id", type: "BIGINT", key: "FK" },
                    { name: "report_date", type: "DATE", key: "" },
                    { name: "opening_stock", type: "INT", key: "" },
                    { name: "stock_in", type: "INT", key: "" },
                    { name: "stock_out", type: "INT", key: "" },
                    { name: "closing_stock", type: "INT", key: "" },
                    { name: "created_at", type: "TIMESTAMP", key: "" },
                    { name: "updated_at", type: "TIMESTAMP", key: "" },
                ],
                x: 1000,
                y: 700,
                width: 220,
                height: 200,
            },
        ];
    }

    /**
     * Get relationships between entities
     * @returns {Array} Array of relationship objects
     */
    getRelationships() {
        return [
            // Core relationships
            { id: "15", from: "4", to: "5", type: "1:M", label: "has" }, // orders -> order_items
            { id: "16", from: "3", to: "5", type: "1:M", label: "contains" }, // products -> order_items
            { id: "17", from: "3", to: "6", type: "1:M", label: "has" }, // products -> stock_batches
            { id: "18", from: "3", to: "9", type: "1:M", label: "has" }, // products -> product_photos

            // Stock management
            { id: "19", from: "3", to: "7", type: "1:M", label: "tracks" }, // products -> stock_movement_logs
            { id: "20", from: "4", to: "7", type: "1:M", label: "affects" }, // orders -> stock_movement_logs
            { id: "21", from: "6", to: "7", type: "1:M", label: "logs" }, // stock_batches -> stock_movement_logs
            { id: "22", from: "3", to: "8", type: "1:M", label: "reserves" }, // products -> stock_reservations
            { id: "23", from: "3", to: "14", type: "1:M", label: "reports" }, // products -> stock_reports

            // Audit trails
            { id: "24", from: "4", to: "11", type: "1:M", label: "audits" }, // orders -> sales_audit_logs
            { id: "25", from: "2", to: "11", type: "1:M", label: "performs" }, // users -> sales_audit_logs
            { id: "26", from: "4", to: "12", type: "1:M", label: "tracks" }, // orders -> payment_audit_logs

            // Notifications
            { id: "27", from: "2", to: "13", type: "1:M", label: "receives" }, // users -> notifications
        ];
    }

    /**
     * Build complete ERD XML structure
     * @param {Array} entities - Database entities
     * @param {Array} relationships - Entity relationships
     * @returns {string} Complete XML
     */
    buildERDXML(entities, relationships) {
        let cellsXML = "";

        // Root cells
        cellsXML += '        <mxCell id="0" />\n';
        cellsXML += '        <mxCell id="1" parent="0" />\n';

        // Add entities
        entities.forEach((entity) => {
            cellsXML += this.generateEntityXML(entity);
        });

        // Add relationships
        relationships.forEach((relationship) => {
            cellsXML += this.generateRelationshipXML(relationship);
        });

        return `<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-01-20T07:00:00.000Z" agent="ERD Generator PT JSU" version="22.1.16" etag="erd-generated">
  <diagram name="ERD - PT Jaya Satwa Unggul" id="erd-pt-jsu">
    <mxGraphModel dx="2000" dy="1200" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1600" pageHeight="1200" math="0" shadow="0">
      <root>
${cellsXML}      </root>
    </mxGraphModel>
  </diagram>
</mxfile>`;
    }

    /**
     * Generate XML for a database entity
     * @param {Object} entity - Entity object
     * @returns {string} Entity XML
     */
    generateEntityXML(entity) {
        let xml = "";

        // Entity header
        xml += `        <mxCell id="${entity.id}" value="${entity.name}" style="swimlane;fontStyle=1;align=center;verticalAlign=top;childLayout=stackLayout;horizontal=1;startSize=26;horizontalStack=0;resizeParent=1;resizeParentMax=0;resizeLast=0;collapsible=1;marginBottom=0;fillColor=#e1d5e7;strokeColor=#9673a6;" vertex="1" parent="1">\n`;
        xml += `          <mxGeometry x="${entity.x}" y="${entity.y}" width="${entity.width}" height="${entity.height}" as="geometry" />\n`;
        xml += "        </mxCell>\n";

        // Entity attributes
        entity.attributes.forEach((attr, index) => {
            const attrId = `${entity.id}_${index + 1}`;
            let style =
                "text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;";

            // Style based on key type
            if (attr.key === "PK") {
                style += "fontStyle=1;fontColor=#d79b00;"; // Bold, orange for PK
            } else if (attr.key === "FK") {
                style += "fontStyle=2;fontColor=#6c8ebf;"; // Italic, blue for FK
            } else if (attr.key === "UQ") {
                style += "fontStyle=4;"; // Underline for unique
            }

            const displayText = `${attr.name} : ${attr.type}${attr.key ? " (" + attr.key + ")" : ""}`;

            xml += `        <mxCell id="${attrId}" value="${this.escapeXML(displayText)}" style="${style}" vertex="1" parent="${entity.id}">\n`;
            xml +=
                '          <mxGeometry y="26" width="220" height="26" as="geometry" />\n';
            xml += "        </mxCell>\n";
        });

        return xml;
    }

    /**
     * Generate XML for a relationship
     * @param {Object} relationship - Relationship object
     * @returns {string} Relationship XML
     */
    generateRelationshipXML(relationship) {
        const style =
            "edgeStyle=entityRelationEdgeStyle;fontSize=12;html=1;endArrow=ERoneToMany;strokeColor=#82b366;fillColor=#d5e8d4;";

        return (
            `        <mxCell id="${relationship.id}" value="${relationship.label}" style="${style}" edge="1" parent="1" source="${relationship.from}" target="${relationship.to}">\n` +
            '          <mxGeometry relative="1" as="geometry" />\n' +
            "        </mxCell>\n"
        );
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

module.exports = ERDGenerator;
