# Requirements Document - PT JSU Sequence Diagrams

## Introduction

Sistem ini memerlukan 6 sequence diagram yang mendetail untuk menggambarkan interaksi antar komponen dalam website PT Jaya Satwa Unggul. Setiap diagram harus menunjukkan alur komunikasi yang jelas, presisi, dan saling terhubung tanpa ada bagian yang terputus.

## Glossary

- **Sequence_Diagram**: Diagram yang menunjukkan interaksi antar objek dalam urutan waktu tertentu
- **Admin_System**: Sistem panel administrasi untuk mengelola website
- **Customer_System**: Sistem yang digunakan oleh pelanggan untuk berbelanja
- **Authentication_Service**: Layanan untuk verifikasi identitas pengguna
- **Stock_Service**: Layanan untuk mengelola inventori dengan algoritma FIFO/FEFO
- **Payment_Service**: Layanan untuk memproses pembayaran melalui Midtrans
- **Notification_Service**: Layanan untuk mengirim notifikasi real-time
- **Database**: Sistem penyimpanan data utama
- **FIFO**: First In First Out - algoritma pengeluaran stok berdasarkan tanggal masuk
- **FEFO**: First Expired First Out - algoritma pengeluaran stok berdasarkan tanggal kadaluarsa
- **WebSocket**: Protokol komunikasi real-time untuk notifikasi
- **Midtrans**: Gateway pembayaran yang digunakan sistem

## Requirements

### Requirement 1

**User Story:** As a system analyst, I want comprehensive sequence diagrams for all major system flows, so that I can understand the complete interaction patterns in PT JSU system.

#### Acceptance Criteria

1. WHEN creating sequence diagrams THEN the System SHALL include all 6 major workflow diagrams
2. WHEN displaying interactions THEN the System SHALL show clear message flows between all participants
3. WHEN showing system responses THEN the System SHALL include proper return messages and acknowledgments
4. WHEN depicting error scenarios THEN the System SHALL show alternative flows and error handling
5. WHEN connecting related processes THEN the System SHALL ensure no disconnected or orphaned interactions

### Requirement 2

**User Story:** As a security analyst, I want detailed admin login sequence diagram, so that I can understand the authentication flow and security measures.

#### Acceptance Criteria

1. WHEN admin attempts login THEN the Authentication_Service SHALL validate credentials against Database
2. WHEN credentials are valid THEN the Authentication_Service SHALL create session and return success response
3. WHEN credentials are invalid THEN the Authentication_Service SHALL return error message and log attempt
4. WHEN session is created THEN the Admin_System SHALL redirect to dashboard with proper authorization
5. WHEN login fails multiple times THEN the Authentication_Service SHALL implement rate limiting and account lockout

### Requirement 3

**User Story:** As a business analyst, I want detailed customer purchase sequence diagram, so that I can understand the complete e-commerce transaction flow.

#### Acceptance Criteria

1. WHEN customer browses products THEN the Customer_System SHALL retrieve product data from Database
2. WHEN customer adds to cart THEN the Customer_System SHALL validate stock availability through Stock_Service
3. WHEN customer proceeds to checkout THEN the Payment_Service SHALL create payment token via Midtrans
4. WHEN payment is completed THEN the Payment_Service SHALL confirm transaction and update order status
5. WHEN order is confirmed THEN the Stock_Service SHALL deduct inventory and send confirmation notification

### Requirement 4

**User Story:** As an inventory manager, I want detailed stock management sequence diagram with FIFO/FEFO algorithms, so that I can understand how inventory is processed.

#### Acceptance Criteria

1. WHEN stock is added THEN the Stock_Service SHALL record batch with entry date and expiry date in Database
2. WHEN stock is consumed THEN the Stock_Service SHALL apply FIFO or FEFO algorithm based on configuration
3. WHEN FIFO is applied THEN the Stock_Service SHALL select oldest entry date batch first
4. WHEN FEFO is applied THEN the Stock_Service SHALL select earliest expiry date batch first
5. WHEN stock is updated THEN the Stock_Service SHALL log movement and update quantities in Database

### Requirement 5

**User Story:** As a system administrator, I want detailed real-time stock notification sequence diagram, so that I can understand how alerts are distributed.

#### Acceptance Criteria

1. WHEN stock level changes THEN the Stock_Service SHALL evaluate threshold conditions
2. WHEN threshold is breached THEN the Notification_Service SHALL create alert message
3. WHEN alert is created THEN the Notification_Service SHALL send real-time notification via WebSocket
4. WHEN notification is sent THEN the Admin_System SHALL display alert in dashboard
5. WHEN staff is online THEN the Notification_Service SHALL also send notification to staff interface

### Requirement 6

**User Story:** As a staff member, I want detailed staff report sequence diagram, so that I can understand how reporting data is generated and accessed.

#### Acceptance Criteria

1. WHEN staff requests report THEN the Admin_System SHALL validate staff permissions
2. WHEN permissions are valid THEN the Database SHALL aggregate data based on report parameters
3. WHEN data is aggregated THEN the Admin_System SHALL format report and calculate metrics
4. WHEN report is ready THEN the Admin_System SHALL display results with filtering options
5. WHEN staff exports report THEN the Admin_System SHALL generate file and provide download link

### Requirement 7

**User Story:** As a technical architect, I want detailed FIFO/FEFO algorithm sequence diagram, so that I can understand the precise implementation of inventory algorithms.

#### Acceptance Criteria

1. WHEN algorithm is triggered THEN the Stock_Service SHALL retrieve all available batches for product
2. WHEN batches are retrieved THEN the Stock_Service SHALL sort batches based on algorithm type (FIFO/FEFO)
3. WHEN FIFO sorting THEN the Stock_Service SHALL order by entry_date ascending
4. WHEN FEFO sorting THEN the Stock_Service SHALL order by expiry_date ascending
5. WHEN consumption occurs THEN the Stock_Service SHALL deduct from first batch and update remaining quantity

### Requirement 8

**User Story:** As a quality assurance analyst, I want all sequence diagrams to have proper error handling, so that I can verify system robustness.

#### Acceptance Criteria

1. WHEN any service call fails THEN the System SHALL show error response and recovery actions
2. WHEN database connection fails THEN the System SHALL show retry mechanism and fallback options
3. WHEN external service is unavailable THEN the System SHALL show timeout handling and user notification
4. WHEN validation fails THEN the System SHALL show error message and input correction flow
5. WHEN system overload occurs THEN the System SHALL show rate limiting and queue management

### Requirement 9

**User Story:** As a system integrator, I want all sequence diagrams to show complete message flows, so that I can implement proper API communications.

#### Acceptance Criteria

1. WHEN showing service calls THEN the Diagram SHALL include request parameters and response data
2. WHEN displaying async operations THEN the Diagram SHALL show callback mechanisms and event handling
3. WHEN depicting database operations THEN the Diagram SHALL show query execution and result processing
4. WHEN showing external integrations THEN the Diagram SHALL include API endpoints and data formats
5. WHEN illustrating real-time communications THEN the Diagram SHALL show WebSocket connections and message types

### Requirement 10

**User Story:** As a documentation specialist, I want all sequence diagrams to be visually consistent and professionally formatted, so that they can be used in technical documentation.

#### Acceptance Criteria

1. WHEN creating diagrams THEN the System SHALL use consistent participant naming and styling
2. WHEN showing message flows THEN the System SHALL use clear arrow types and message labels
3. WHEN depicting time sequences THEN the System SHALL maintain proper chronological ordering
4. WHEN displaying alternative flows THEN the System SHALL use proper conditional notation and grouping
5. WHEN showing system boundaries THEN the System SHALL clearly separate internal and external components
