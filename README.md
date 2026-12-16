# SwiftClinic — Clinic Appointment & Patient Management System

## Project Initiation & Domain Modelling

**Project Name:** SwiftClinic  
**Domain:** Healthcare / Outpatient Clinic Appointment & Patient Management System  
**Tech Stack (Planned):** PHP & Laravel, Relational Database (MySQL/PostgreSQL), Blade, Vanilla JS (Fetch API), Payment Gateway & Email Notifications  
**Phase:** Phase 1 — Object-Oriented Domain Modelling (Pre-Development Blueprint)

---

## 1. Overview & Purpose

**SwiftClinic** is an object-oriented clinic management platform designed to streamline outpatient bookings, doctor schedules, medical document handling, and administrative oversight.

Before writing Laravel migrations, controllers, or views, this domain model defines the **seven core classes** (`User`, `Patient`, `Doctor`, `Admin`, `Specialty`, `Appointment`, and `Document`), their **encapsulation rules** (`+`, `-`, `#`), **inheritance hierarchy**, and **cardinal relationships** (`1` to `0..*`) as represented in the project UML Class Diagram.

---

## 2. Scope: What This Model Is vs. What It Is Not

To keep the domain design focused and easy to defend, it is important to distinguish between **what is included** in this Phase 1 blueprint and **what is intentionally excluded** at this stage:

| Aspect | What Is Included (In Scope) | What Is NOT Included (Out of Scope for Now) |
| :--- | :--- | :--- |
| **System Architecture** | Core Object-Oriented domain classes, attributes, methods, visibility modifiers, inheritance, and multiplicities. | Database table schemas, foreign key SQL constraints, Laravel Eloquent models, or framework-specific traits. |
| **User Roles** | Inheritance hierarchy showing how `Patient`, `Doctor`, and `Admin` extend a shared `User` base class. | Authentication middleware, password hashing implementations, session tokens, or OAuth providers. |
| **Doctor Onboarding** | Self-registration (`+ register()`) paired with an approval flag (`- isApproved`) managed by `Admin` (`+ approveDoctor()`). | Multi-step KYC background verification workflows or external medical board API lookups. |
| **Appointments** | Booking, cancellation, status lifecycle (`- status`), and payment state tracking (`- paymentStatus`, `+ markAsPaid()`). | Separate `Payment` gateway transaction logs, refund dispute workflows, or recurring calendar sync rules. |
| **Documents** | File metadata (`- fileName`, `- filePath`, `- fileType`), upload actions (`+ uploadDocument()`, `+ uploadPrescription()`), and access checks (`+ canBeAccessedBy()`). | Physical storage disk drivers (`storage/app/private`), MIME-type virus scanning, or PDF rendering engines. |
| **UI / Frontend** | Conceptual domain actions (e.g., `+ viewSchedule()`, `+ viewSystemStats()`). | Blade templates, CSS styling, Fetch API endpoints, or wireframes. |

---

## 3. UML Notation & Visibility Guide

Every attribute and method in the SwiftClinic class diagram uses standard UML visibility symbols to enforce **encapsulation** (controlling what data can be touched directly versus what must go through controlled methods):

* **`+` Public:** Accessible from anywhere in the system. Used for **methods/actions** that users or other classes are allowed to trigger (e.g., `+ login()`, `+ bookAppointment()`, `+ download()`).
* **`-` Private:** Accessible **only inside the class where it is defined**. Used for sensitive domain attributes like `- paymentStatus`, `- isApproved`, and `- filePath` so external classes cannot overwrite them without calling a validated public method (such as `+ markAsPaid()`).
* **`#` Protected:** Accessible inside the parent class **and its child subclasses**. Used exclusively on `User` attributes (`# id`, `# name`, `# email`, `# password`, `# phone`, `# role`) so `Patient`, `Doctor`, and `Admin` inherit and access them directly while keeping them hidden from unrelated classes.

---

## 4. Inheritance Structure (`User` Parent Class)

Rather than duplicating login credentials and contact details across three separate user classes, SwiftClinic uses **Generalization / Inheritance**:

* **`User` (Parent / Superclass):** Holds shared identity attributes (`# id`, `# name`, `# email`, `# password`, `# phone`, `# role`) and common authentication/profile methods (`+ login()`, `+ logout()`, `+ updateProfile()`).
* **`Patient` (Subclass of `User`):** Inherits all `#` protected fields and `+` public methods from `User`, adding patient-specific medical attributes (`- dateOfBirth`, `- gender`, `- bloodGroup`, `- medicalHistory`) and booking actions.
* **`Doctor` (Subclass of `User`):** Inherits from `User`, adding clinical credentials (`- licenseNumber`, `- consultationFee`, `- bio`, `- isApproved`) and schedule/prescription actions.
* **`Admin` (Subclass of `User`):** Inherits from `User`, adding administrative scope (`- adminPage` / `- adminLevel`) and system governance actions (`+ addDoctor()`, `+ approveDoctor()`, `+ removeDoctor()`, `+ manageSpecialty()`, `+ viewSystemStats()`).

---

## 5. Class-by-Class Breakdown

### 5.1 `User` *(Base Class)*
* **Protected Attributes (`#`):** `id`, `name`, `email`, `password`, `phone`, `role`
* **Public Methods (`+`):**
  * `login()` — Authenticates a user into the system.
  * `logout()` — Ends the active user session.
  * `updateProfile()` — Updates shared user contact/account information.

### 5.2 `Patient` *(Inherits from `User`)*
* **Private Attributes (`-`):** `dateOfBirth`, `gender`, `bloodGroup`, `medicalHistory`
* **Public Methods (`+`):**
  * `register()` — Creates a new patient account.
  * `bookAppointment()` — Requests a consultation slot with a chosen doctor.
  * `cancelAppointment()` — Cancels an eligible upcoming appointment.
  * `uploadDocument()` — Attaches medical history or lab test files to an appointment.
  * `viewAppointment()` — Views upcoming and past appointment records.

### 5.3 `Doctor` *(Inherits from `User`)*
* **Private Attributes (`-`):** `doctorLicenseNumber`, `consultationFee`, `bio`, `isApproved`
* **Public Methods (`+`):**
  * `register()` — Submits a doctor registration request (defaults to unapproved until verified by Admin).
  * `viewSchedule()` — Displays assigned appointments.
  * `acceptAppointment()` — Confirms a pending patient booking.
  * `rejectAppointment()` — Declines an appointment request.
  * `completeAppointment()` — Marks an appointment as finished after consultation.
  * `uploadPrescription()` — Attaches a prescription or clinical note to a completed appointment.

### 5.4 `Admin` *(Inherits from `User`)*
* **Private Attributes (`-`):** `adminPage` *(administrative dashboard scope/level)*
* **Public Methods (`+`):**
  * `addDoctor()` — Directly creates a verified doctor account.
  * `approveDoctor()` — Approves a self-registered doctor (`isApproved = true`).
  * `removeDoctor()` — Deactivates or removes a doctor from the clinic.
  * `manageSpecialty()` — Creates, updates, or removes medical specialties.
  * `viewSystemStats()` — Views clinic-wide metrics (patients, doctors, bookings, revenue).

### 5.5 `Specialty`
* **Private Attributes (`-`):** `id`, `name`, `description`
* **Public Methods (`+`):**
  * `requestDoctors()` — Retrieves all approved doctors practicing under this specialty.

### 5.6 `Appointment`
* **Private Attributes (`-`):** `id`, `scheduledAt`, `status`, `paymentStatus`, `notes`
* **Public Methods (`+`):**
  * `updateStatus()` — Transitions the appointment state (e.g., *Pending* → *Confirmed* → *Completed*).
  * `markAsPaid()` — Updates `paymentStatus` once consultation payment is verified.
  * `cancel()` — Cancels the appointment if cancellation rules permit.

### 5.7 `Document`
* **Private Attributes (`-`):** `id`, `fileName`, `filePath`, `fileType`, `uploadedAt`
* **Public Methods (`+`):**
  * `download()` — Streams the stored medical file to an authorized user.
  * `accessibleByUser()` — Verifies whether a given `User` (Patient, assigned Doctor, or Admin) has permission to view/download the file.

---

## 6. Relationships & Multiplicities Explained

The associations in the diagram enforce SwiftClinic's core business rules (`0..*` means **zero or many**):

1. **`Specialty` (`1`) ──── (`0..*`) `Doctor`**
   * **Meaning:** One medical specialty (e.g., *Pediatrics*, *Cardiology*) can have **zero or many** doctors, while each doctor belongs to **one** primary specialty.
   * **Why `0..*`?** When an Admin first creates a new specialty, zero doctors are assigned to it initially; over time, many doctors can join.
2. **`Patient` (`1`) ──── (`0..*`) `Appointment`**
   * **Meaning:** One patient can book **zero or many** appointments over time, and each appointment belongs to **one** patient.
3. **`Doctor` (`1`) ──── (`0..*`) `Appointment`**
   * **Meaning:** One doctor handles **zero or many** appointments on their schedule, and each appointment is assigned to **one** doctor.
   * **Why `Appointment` is a separate class:** A patient can see many doctors and a doctor treats many patients (a many-to-many relationship). `Appointment` resolves this into two clean one-to-many links and stores visit-specific details (`scheduledAt`, `status`, `paymentStatus`).
4. **`Appointment` (`1`) ──── (`0..*`) `Document`**
   * **Meaning:** One appointment can have **zero or many** attached documents (e.g., lab reports uploaded by the patient and prescriptions uploaded by the doctor). Attaching documents to `Appointment` keeps every medical file tied to the exact consultation it belongs to.

---

## 7. Quick Walkthrough Checklist (For Defense Presentation)

When explaining this model, walk through it in four steps:
1. **Start at the Top (`User`):** Explain how `User` centralizes shared credentials (`#` protected) and login/logout actions (`+` public) so `Patient`, `Doctor`, and `Admin` inherit them without code duplication.
2. **Contrast the Three Roles:** Point out how each child class adds only what is unique to its role (medical history for `Patient`, license/approval status for `Doctor`, governance tools for `Admin`).
3. **Trace the Core Workflow (`Specialty` → `Doctor` → `Appointment` ← `Patient`):** Show how a patient browses a specialty, picks an approved doctor, and creates an `Appointment` bridging both parties.
4. **Show Document Security (`Appointment` → `Document`):** Explain that files are attached to specific appointments and protected by private paths (`- filePath`) and explicit authorization checks (`+ accessibleByUser()`).
