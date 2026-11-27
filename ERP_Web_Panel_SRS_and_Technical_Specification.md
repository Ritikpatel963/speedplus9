WEB ERP

Software Requirements& Technical Specification

Phase 1 – Web Panel Development

A modular, multi-industry business management platform for India

Document Version 1.0  |  Prepared: November 2026

Document Control




| Item | Details |

| --- | --- |

| Document title | ERP Web Panel – Software Requirements & Technical Specification |

| Version | 1.0 |

| Current delivery scope | Phase 1 – Web ERP panel |

| Target market | Businesses across India, including GST-registered and eligible non-GST businesses |

| Future platforms | Desktop POS, Android/iOS applications, e-commerce integrations and AI automation |

| Status | Initial product and engineering specification; detailed design and compliance review required before production |





## 1. Executive Summary


The proposed product is a configurable ERP and business management platform inspired by the broad workflow coverage of established Indian billing and inventory products such as Speed Plus 9. It is intended to serve different business categories in India through configurable modules, industry-specific settings and a common underlying accounting and inventory engine.

The first delivery will focus exclusively on a complete web panel. The architecture must be designed so that desktop and mobile applications can be added later without rewriting core business rules. The web panel will provide centralized management of sales, purchases, inventory, parties, accounting, GST-related records, payments, users and reports.

GST-compliant billing and legitimate non-GST commercial billing are both first-class requirements. The system must not provide a feature that allows a GST-registered business to improperly suppress tax on a taxable supply. Invoice types and tax treatment must be controlled by business registration status, transaction type and applicable law.


## 2. Product Vision and Objectives


Provide one configurable business platform that can support multiple industries and business sizes.

Make routine billing, purchasing, stock control and accounting workflows fast and easy to use.

Support GST workflows relevant to Indian businesses, with clear tax configuration and traceable records.

Support lawful non-GST commercial documents for businesses and transactions where GST is not applicable or the business is not registered.

Maintain accurate stock and financial ledgers with auditable transactions.

Use a modular architecture that supports future desktop, mobile, offline and integration capabilities.

Provide role-based access, company/branch separation, data security and reliable backups.


## 3. Scope and Delivery Phases





| Phase | Scope | Delivery status |

| --- | --- | --- |

| Phase 1 | Responsive web ERP panel: authentication, company setup, masters, sales, purchases, inventory, accounting, GST records, payments, reports, users and settings. | IN SCOPE |

| Phase 2 | Desktop application / POS workflows, receipt printing, hardware integration and selected offline capability. | Future |

| Phase 3 | Android and iOS applications for owners, sales staff and field operations. | Future |

| Phase 4 | E-commerce, marketplace, website and external channel integrations. | Future |

| Phase 5 | AI-assisted insights, automation, forecasting and intelligent recommendations. | Future |




Phase 1 must not depend on a desktop or mobile client. All core business rules should live in backend services and be exposed through documented APIs.


## 4. Target Users and Business Types


The platform should be suitable for retail shops, wholesalers, distributors, manufacturers, service providers, traders and other small-to-medium businesses. Industry differences should be handled through configuration and optional modules rather than separate applications.




| User role | Typical responsibilities |

| --- | --- |

| Business owner / administrator | Company setup, financial overview, users, permissions, reports and configuration. |

| Accountant | Sales and purchase review, ledgers, receipts, payments, tax records and financial reports. |

| Sales operator / cashier | Create quotations, invoices, commercial bills, receipts and returns within assigned permissions. |

| Purchase operator | Record supplier invoices, purchase returns and incoming stock. |

| Inventory manager | Manage items, stock transfers, adjustments, batches, serials and stock counts. |

| Branch manager | Monitor and operate assigned branch/location data. |





## 5. Functional Requirements – Phase 1



## 5.1 Authentication and User Management


Secure login, logout, password reset and session management.

Create users and assign roles/permissions.

Support granular permissions for view, create, edit, delete, approve, export and print actions.

Restrict users to permitted companies, branches and locations.

Maintain login and important user activity logs.


## 5.2 Company, Branch and Financial Year Setup


Create and manage one or more businesses under an account, subject to subscription rules.

Capture legal/trade name, address, contact details, logo and business category.

Capture GSTIN and registration status where applicable; validate formats and retain verification status.

Configure state, place of supply defaults, invoice numbering, currency, time zone and financial year.

Support branches/godowns and location-specific stock where enabled.


## 5.3 Dashboard


Show sales, purchases, receivables, payables, cash/bank balances and stock value.

Provide date filters, branch filters and comparison periods.

Show low-stock alerts, overdue balances and recent transactions.

Respect user permissions and data scope for every dashboard metric.


## 5.4 Masters and Catalog





| Master | Key fields / behaviour |

| --- | --- |

| Products / services | Name, SKU, barcode, category, unit, HSN/SAC where relevant, tax rate, sale/purchase price, opening stock and status. |

| Units | Unit name, symbol, decimal precision and conversion rules where supported. |

| Categories / brands | Hierarchical categories and optional brand records. |

| Customers | Name, contact, billing/shipping address, GSTIN where applicable, state, credit limit and opening balance. |

| Suppliers | Name, contact, address, GSTIN where applicable, payment terms and opening balance. |

| Warehouses / godowns | Location, branch mapping and stock tracking settings. |

| Payment methods | Cash, bank, UPI, card, cheque and configurable methods. |





## 5.5 Sales and Billing


Sales must support a configurable document lifecycle and clear separation between tax invoices and other commercial documents.

Create quotations/estimates and convert approved quotations into sales documents.

Create GST tax invoices for eligible taxable supplies by GST-registered businesses, subject to applicable rules.

Create Bill of Supply where legally applicable, including relevant composition/exempt-supply scenarios.

Create non-GST commercial invoices or cash memos for eligible non-registered businesses or transactions where GST is not applicable.

Support line discounts, invoice discounts, charges, round-off, multiple payment modes and partial payments.

Support sales returns, credit notes and cancellation/reversal workflows with audit history.

Print, download and share invoices as PDF; support configurable templates and numbering.

Prevent editing of finalized documents except through controlled amendment, cancellation or reversal workflows.


## 5.6 Purchase Management


Record supplier bills and purchase invoices.

Support purchase orders and goods-received workflows where enabled.

Record item quantities, rates, discounts, tax components, freight and other charges.

Support purchase returns and debit-note workflows.

Update stock and supplier balances through controlled posting rules.

Attach scanned bills or supporting documents where enabled.


## 5.7 Inventory and Stock


Maintain stock ledger entries for every stock-affecting transaction.

Support opening stock, stock receipts, sales issues, purchase returns, sales returns, transfers and adjustments.

Support multiple warehouses/godowns and branch-wise stock.

Provide stock on hand, stock valuation, low-stock and movement reports.

Design the data model to allow batch, expiry and serial-number tracking as optional capabilities.

Prevent negative stock by configurable policy; record overrides with user and reason where allowed.


## 5.8 Accounting and Payments


Use a double-entry accounting foundation with chart of accounts and ledgers.

Generate balanced journal postings from finalized sales, purchases, receipts, payments and adjustments.

Support cash/bank accounts, receipts, payments, contra and journal vouchers.

Track customer receivables, supplier payables, credit terms and outstanding ageing.

Support opening balances and financial-year closing controls.

Provide day book, ledger, trial balance, profit and loss and balance sheet reports.

Do not allow a posted financial transaction to silently change ledger balances; use reversal and reposting.


## 5.9 GST and Tax Records


Maintain GST registration details and tax configuration by company/branch as applicable.

Support HSN/SAC, tax rates, CGST/SGST/IGST/cess configuration where relevant.

Determine tax treatment using registration status, place of supply, supply type and configured transaction details.

Provide GST sales/purchase summaries and data exports to support filing and reconciliation workflows.

Keep tax calculations reproducible and preserve the tax values used on finalized documents.

Treat government portal filing, e-invoicing and e-way bill integrations as separately scoped integrations requiring credentials, testing and compliance review.

Compliance guardrail: the application must not offer a generic “remove GST” switch on a taxable supply where GST is legally chargeable. Non-GST documents must be available only for legitimate cases and clearly labelled so they are not confused with GST tax invoices.


## 5.10 Reports and Exports


Sales, purchase, sales-return and purchase-return reports.

Stock summary, stock ledger, valuation and movement reports.

Customer/supplier outstanding and ageing reports.

Cash book, bank book, day book, ledger, trial balance, P&L and balance sheet.

GST-oriented summaries and transaction exports.

Export permitted reports to PDF, Excel or CSV with access controls.


## 5.11 Settings and Audit Trail


Invoice formats, numbering series, print preferences and document terms.

Tax, units, payment methods, branches, warehouses and notification settings.

Record who created, edited, approved, posted, cancelled or reversed important records.

Capture timestamps, affected record, action type and reason where required.

Restrict destructive actions and preserve audit history.


## 6. Proposed Web Panel Navigation





| Main menu | Subsections / screens |

| --- | --- |

| Dashboard | Business overview, alerts, quick actions |

| Sales | Quotations, GST invoices, Bills of Supply, commercial bills, cash memos, sales returns, credit notes |

| Purchases | Purchase orders, supplier bills, purchase returns, debit notes |

| Inventory | Products, categories, units, stock summary, stock ledger, transfers, adjustments, warehouses |

| Parties | Customers, suppliers, outstanding balances |

| Accounting | Chart of accounts, vouchers, receipts, payments, journals, cash/bank books, financial statements |

| GST | Company GST profile, tax settings, sales/purchase summaries, exports and reconciliation workspace |

| Reports | Sales, purchase, stock, party, accounting and tax reports |

| Users | Users, roles, permissions, activity logs |

| Settings | Company, branches, financial year, invoice templates, numbering and preferences |





## 7. Core Business Rules and Data Integrity


Every business record must be associated with a tenant/company; branch and warehouse references must be validated.

Use unique, company-scoped document numbers with configurable prefixes and financial-year rules.

Finalized documents must be immutable in normal operation. Corrections must use controlled edit-before-post, cancellation, credit/debit note or reversal flows.

Stock ledger and accounting ledger entries must be generated atomically with the source transaction wherever possible.

Use database transactions for posting operations and enforce balanced journal entries.

Store monetary values with appropriate decimal precision; avoid floating-point arithmetic for money.

Preserve the applied tax rate, taxable value and tax amounts on posted documents so historical invoices do not change when master tax settings are updated.

Use soft deletion or archival for master records referenced by transactions; do not physically delete posted financial history.

Record audit events for sensitive operations and permission changes.


## 8. Recommended Technical Architecture


Recommended approach: a Laravel modular monolith with a documented REST API. This is simpler to deliver and operate than microservices at the initial stage while still providing clear module boundaries.




| Layer | Recommended technology / responsibility |

| --- | --- |

| Frontend | HTML, CSS with JavaScript; responsive web interface; reusable form, table, dashboard and print components. |

| Backend | Laravel modular monolith; validation, authorization, domain services, posting workflows and API resources. |

| Database | MySQL; normalized transactional schema, indexes, foreign keys and tenant/company scoping. |

| Cache / queues | Redis for cache, queue processing, rate limiting and background report/export jobs. |

| File storage | Private object/local storage for logos, attachments and generated PDFs; signed access where appropriate. |

| API | Versioned REST endpoints under /api/v1 with consistent validation and error responses. |

| Deployment | Linux server/container deployment, HTTPS, environment-based configuration, automated backups and monitoring. |





## 8.1 Suggested Backend Modules


Identity & Access

Tenancy / Organization

Catalog & Masters

Sales

Purchases

Inventory

Accounting

Tax / GST

Payments

Reporting

Files & Documents

Audit & Notifications

Subscription / Plan management (if SaaS)


## 8.2 API Design Principles


Use versioned endpoints such as /api/v1/sales/invoices and /api/v1/products.

Use consistent pagination, filtering, sorting and validation error formats.

Apply authentication and policy authorization on every protected endpoint.

Use idempotency protection for payment and posting actions where retries may occur.

Document APIs using OpenAPI/Swagger.

Do not expose database IDs or records across company boundaries without authorization.


## 9. High-Level Data Model


The following is a logical entity inventory, not the final ER diagram. Detailed relationships, indexes, constraints and posting tables should be designed during database design.




| Domain | Core entities |

| --- | --- |

| Organization | users, organizations, companies, branches, warehouses, financial_years |

| Access | roles, permissions, role_permissions, user_company_access, user_branch_access |

| Masters | products, services, categories, units, tax_rates, customers, suppliers, payment_methods |

| Sales | quotations, sales_invoices, sales_invoice_items, sales_returns, credit_notes |

| Purchases | purchase_orders, purchase_bills, purchase_bill_items, purchase_returns, debit_notes |

| Inventory | stock_ledger, stock_transfers, stock_adjustments, stock_batches (optional), serial_numbers (optional) |

| Accounting | accounts, vouchers, voucher_entries, journal_entries, fiscal_periods |

| Payments | receipts, payments, payment_allocations, bank_accounts |

| Compliance / audit | gst_profiles, tax_summaries, audit_logs, document_sequences |

| System | attachments, notifications, activity_logs, settings |





## 10. Security, Privacy and Reliability


Enforce HTTPS and secure cookie/session settings.

Hash passwords using framework-supported secure hashing; never store plaintext passwords.

Use role-based and company/branch-scoped authorization on the server, not only in the UI.

Validate and sanitize inputs; protect against SQL injection, XSS, CSRF and insecure direct object references.

Apply rate limits to authentication and sensitive endpoints.

Encrypt secrets and credentials; keep them outside source control.

Maintain automated database backups and periodically test restoration.

Log application errors and monitor queue failures, storage capacity and server health.

Define retention, export and deletion policies consistent with applicable law and customer agreements.


## 11. Non-Functional Requirements





| Area | Requirement |

| --- | --- |

| Usability | Responsive, consistent interface with keyboard-friendly billing and clear validation. |

| Performance | Common list and detail screens should be optimized with pagination, indexes and query profiling. |

| Scalability | Support growth in companies, users, items and transactions through modular code and horizontal deployment options. |

| Availability | Production deployment should include monitoring, backups and documented recovery procedures. |

| Maintainability | Use coding standards, module boundaries, automated tests and documented APIs. |

| Compatibility | Support current mainstream desktop browsers; test common screen sizes and printing. |

| Localization | Support INR, Indian number/date formats and configurable regional tax data. |

| Auditability | Important financial and administrative actions must be traceable. |





## 12. Testing and Acceptance Criteria



## 12.1 Required Testing


Unit tests for tax calculations, totals, discounts, rounding and accounting posting rules.

Feature/API tests for authentication, permissions, company isolation and document workflows.

Integration tests covering sales-to-stock, purchase-to-stock and transaction-to-ledger posting.

Regression tests for returns, cancellations, credit notes and reversal flows.

Security testing for authorization bypass, tenant isolation and common web vulnerabilities.

User acceptance testing with representative retail, wholesale, service and non-GST workflows.


## 12.2 Phase 1 Acceptance Checklist


A company can be created and configured with its registration and financial-year details.

Administrators can create users and assign role/branch permissions.

Products, customers and suppliers can be maintained.

A user can create, finalize, print and retrieve supported sales document types.

Purchase transactions update supplier balances and stock correctly.

Stock ledger reflects all stock-affecting transactions.

Posted financial transactions generate balanced accounting entries.

GST summaries and permitted exports reconcile to underlying transactions.

Reports respect date, company, branch and permission filters.

Audit logs capture key changes and reversals.

No user can access another company's data by changing a URL or API identifier.


## 13. Suggested Development Plan





| Workstream | Main deliverables |

| --- | --- |

| Sprint group 1 – Foundation | Repository setup, environments, authentication, tenancy, roles and permissions, base UI shell. |

| Sprint group 2 – Company & masters | Company/branch setup, financial year, products, units, customers, suppliers, warehouses. |

| Sprint group 3 – Sales | Quotation, invoice and commercial document flows, numbering, PDF/print templates, returns. |

| Sprint group 4 – Purchase & inventory | Purchase bills, purchase returns, stock ledger, transfers, adjustments and stock reports. |

| Sprint group 5 – Accounting & GST | Chart of accounts, vouchers, receipts/payments, posting engine, tax calculations and GST summaries. |

| Sprint group 6 – Reports & hardening | Dashboards, reports, audit trail, security review, performance tuning, UAT and production readiness. |




Sprint duration and staffing should be finalized after the team confirms the UI framework, detailed workflows, integrations and acceptance test cases.


## 14. Items Requiring Detailed Design Before Development


Final industry list and which features are enabled by default for each business type.

Exact GST document rules and tax calculation cases, reviewed by a qualified Indian GST professional.

Invoice numbering, financial-year rollover and branch-wise numbering policy.

Inventory valuation method and negative-stock policy.

Accounting chart of accounts and default voucher posting templates.

Multi-company subscription model, plan limits and data retention policy.

Required integrations: payment gateway, SMS/email/WhatsApp, GST portal/e-invoice/e-way bill providers, barcode and printers.

Final web UI wireframes, database ER diagram, API contract and detailed task estimates.


## 15. Out of Scope for Phase 1


Native Android and iOS applications.

Dedicated Windows/macOS desktop application.

Offline desktop POS and hardware-specific integrations beyond basic browser printing.

Full e-commerce storefront and marketplace synchronization.

AI forecasting, AI assistant and automated business recommendations.

Unconfirmed third-party integrations or automatic government filing.


## 16. Recommended Immediate Next Steps


Approve the Phase 1 module list and confirm the first target business workflows.

Prepare detailed screen-wise UI/UX wireframes for the web panel.

Create the database ER diagram, including stock and accounting ledgers.

Define GST and non-GST document decision rules with professional compliance review.

Prepare API specifications and a development backlog with testable acceptance criteria.

Build the foundation and deliver a working end-to-end sales transaction before expanding to all modules.

Appendix A – Key Product Principles

One core product, configurable by business type.

Web-first delivery, API-first architecture.

Financial and inventory ledgers are the source of truth.

GST and legitimate non-GST workflows are distinct, controlled document paths.

No silent mutation of finalized financial history.

Security, auditability and company data isolation are mandatory from the beginning.

Appendix B – Important Disclaimer

This document is a product and engineering specification, not legal, tax or accounting advice. GST treatment, invoice requirements, e-invoicing, e-way bills, record retention and statutory reporting must be validated against current Indian law and the business's actual registration and transaction circumstances before release. The software should be configurable and should preserve an auditable record of the rules applied.