# Requirements Document

## Introduction

This document specifies the requirements for fixing the monthly sales report filter functionality. Currently, when a user selects a specific month (e.g., November 2025) and clicks "Load Report", the system does not filter the report data by the selected month. Instead, it shows data for the entire year. This bug prevents users from viewing sales data for specific months.

## Glossary

-   **Sales Report System**: The web application component that displays sales analytics and reports
-   **Monthly Filter**: The user interface control that allows selection of a specific year and month
-   **Report Data**: Sales information including total sales, orders, and trends for a given time period
-   **Backend API**: The server-side endpoint that processes report requests and returns filtered data

## Requirements

### Requirement 1

**User Story:** As an admin user, I want to select a specific month and view sales data for only that month, so that I can analyze monthly performance accurately.

#### Acceptance Criteria

1. WHEN a user selects a specific month using the month input field THEN the system SHALL capture both the year and month values
2. WHEN a user clicks the "Load Report" button THEN the system SHALL send the selected year and month to the backend API
3. WHEN the backend receives a monthly report request THEN the system SHALL filter sales data to include only orders from the specified month
4. WHEN the filtered data is returned THEN the system SHALL display summary cards showing totals for only the selected month
5. WHEN the chart is rendered THEN the system SHALL show daily sales trends within the selected month only

### Requirement 2

**User Story:** As an admin user, I want the monthly report to show accurate summary statistics, so that I can make informed business decisions.

#### Acceptance Criteria

1. WHEN viewing a monthly report THEN the system SHALL calculate total sales from orders within the selected month only
2. WHEN viewing a monthly report THEN the system SHALL count total orders from the selected month only
3. WHEN viewing a monthly report THEN the system SHALL calculate average order value based on the selected month's data only
4. WHEN viewing a monthly report THEN the system SHALL calculate the manual sales percentage from the selected month's data only

### Requirement 3

**User Story:** As an admin user, I want the monthly report chart to display daily breakdown, so that I can see sales patterns throughout the month.

#### Acceptance Criteria

1. WHEN a monthly report is loaded THEN the system SHALL display a chart with daily data points for each day in the selected month
2. WHEN the chart displays daily data THEN the system SHALL label each data point with the day of the month
3. WHEN there are no sales on a particular day THEN the system SHALL display zero for that day's sales
4. WHEN the user hovers over a data point THEN the system SHALL show the exact date and sales amount in a tooltip
