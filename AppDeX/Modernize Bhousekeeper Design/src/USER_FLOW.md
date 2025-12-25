# 🏠 AppDeX - Complete User Flow Documentation (Administrator Only)

## 📋 Table of Contents
1. [Page Structure](#page-structure)
2. [Detailed User Flow](#detailed-user-flow)
3. [Module Breakdown](#module-breakdown)
4. [Data Relationships](#data-relationships)
5. [Authentication Flow](#authentication-flow)

---

## 🎯 Page Structure

```
AppDeX App (For Boarding House Owners)
│
├── 1. Landing Page
│   └── Features, About, CTA sections
│
├── 2. Login/Signup Page
│   ├── Login Form
│   └── Signup Form (For Property Owners)
│
└── 3. Dashboard (Main App)
    ├── Home/Overview
    ├── Rooms Management
    ├── Boarders Management
    ├── Invoices Management
    ├── Payments Management
    └── Analytics
```

---

## 🔄 Detailed User Flow

### **1. LANDING PAGE** (`/components/LandingPage.tsx`)

**Purpose:** First impression, marketing, conversion for property owners

**User Actions:**
```
┌─────────────────────────────────────────────────┐
│              LANDING PAGE                        │
│                                                  │
│  [Navigation Bar]                                │
│  ├── AppDeX Logo                                 │
│  ├── "Features" → Smooth scroll to #features    │
│  ├── "About" → Smooth scroll to #about          │
│  └── "Get Started" → Go to Login Page           │
│                                                  │
│  [Hero Section]                                  │
│  ├── Main Headline                               │
│  ├── "Start Using Now" → Go to Login Page       │
│  └── "Learn More" → Scroll to #features         │
│                                                  │
│  [Features Section] (id="features")              │
│  ├── 6 Feature Cards:                            │
│  │   • Room & Bed Tracking                       │
│  │   • Boarder Management                        │
│  │   • Easy Invoicing                            │
│  │   • Payment Tracking                          │
│  │   • Simple Reports                            │
│  │   └── Stay Organized                          │
│                                                  │
│  [CTA Section]                                   │
│  └── "Get Started Now" → Go to Login Page       │
│                                                  │
│  [About Section] (id="about")                    │
│  ├── Feature Grid (Visual)                       │
│  └── Product Vision + Benefits                   │
│                                                  │
│  [Footer]                                        │
│  └── Privacy, Terms, Contact links               │
└─────────────────────────────────────────────────┘
```

**Exit Points:**
- ✅ "Get Started" buttons → **Login/Signup Page**
- ✅ "Features" link → Scroll to features section
- ✅ "About" link → Scroll to about section

---

### **2. LOGIN/SIGNUP PAGE** (`/components/LoginPage.tsx`)

**Purpose:** Admin authentication and registration

**User Actions:**
```
┌─────────────────────────────────────────────────┐
│           LOGIN/SIGNUP PAGE                      │
│                                                  │
│  [Back Button] → Return to Landing Page         │
│                                                  │
│  [Left Side - Branding]                          │
│  ├── AppDeX Logo                                 │
│  ├── Tagline                                     │
│  └── Stats Cards (Properties, Owners, Rate)      │
│                                                  │
│  [Right Side - Forms]                            │
│                                                  │
│  ╔═══════════════════════════════════╗          │
│  ║        LOGIN MODE (Default)        ║          │
│  ╠═══════════════════════════════════╣          │
│  ║ • Email field (required)           ║          │
│  ║ • Password field (required)        ║          │
│  ║   └── Show/Hide toggle             ║          │
│  ║ • Remember Me checkbox             ║          │
│  ║ • Forgot Password link             ║          │
│  ║                                    ║          │
│  ║ [Login Button] → Dashboard         ║          │
│  ║                                    ║          │
│  ║ "Don't have account?" [Sign up]    ║          │
│  ║   └── Switch to Signup Mode        ║          │
│  ║                                    ║          │
│  ║ Demo Credentials Box:              ║          │
│  ║ Email: admin@example.com           ║          │
│  ║ Password: password123              ║          │
│  ╚═══════════════════════════════════╝          │
│                                                  │
│  ╔═══════════════════════════════════╗          │
│  ║         SIGNUP MODE                ║          │
│  ╠═══════════════════════════════════╣          │
│  ║ • Full Name field (min 2 chars)    ║          │
│  ║ • Email field (unique required)    ║          │
│  ║ • Password field (min 6 chars)     ║          │
│  ║   └── Show/Hide toggle             ║          │
│  ║ • Confirm Password (must match)    ║          │
│  ║   └── Show/Hide toggle             ║          │
│  ║                                    ║          │
│  ║ [Create Account] → Auto-login →    ║          │
│  ║   Success message → Switch to      ║          │
│  ║   Login mode after 2 seconds       ║          │
│  ║                                    ║          │
│  ║ "Already have account?" [Log in]   ║          │
│  ║   └── Switch to Login Mode         ║          │
│  ╚═══════════════════════════════════╝          │
└─────────────────────────────────────────────────┘
```

**Authentication Logic:**
- ✅ **Default Account:** admin@example.com / password123
- ✅ **New Owner Registration:** Saved to backend (or localStorage in mock)
- ✅ **Login Validation:** Checks against stored users
- ✅ **Session Management:** Stores current user
- ✅ **Remember Me:** Persists email

**Exit Points:**
- ✅ "Back" → **Landing Page**
- ✅ Successful Login → **Dashboard**
- ✅ Successful Signup → Auto-switch to Login → **Dashboard**

---

### **3. DASHBOARD** (`/components/Dashboard.tsx`)

**Purpose:** Main application interface for all owner operations

**Layout:**
```
┌──────────────────────────────────────────────────────────┐
│  [TOP HEADER]                                             │
│  🏠 AppDeX | [Global Search] | User | [Logout]           │
└──────────────────────────────────────────────────────────┘
┌──────────────────────────────────────────────────────────┐
│  [NAVIGATION TABS]                                        │
│  [Home] [Rooms] [Boarders] [Invoices] [Payments] [📊]   │
└──────────────────────────────────────────────────────────┘
┌──────────────────────────────────────────────────────────┐
│                                                           │
│                    CONTENT AREA                          │
│              (Changes based on active tab)               │
│                                                           │
└──────────────────────────────────────────────────────────┘
```

**Navigation Flow:**
```
Dashboard
├── Header Actions
│   ├── Global Search → Searches across all modules
│   ├── Username Display → Shows logged-in user
│   └── Logout → Returns to Landing Page
│
└── Tab Navigation
    ├── Home (Overview)
    ├── Rooms
    ├── Boarders
    ├── Invoices
    ├── Payments
    └── Analytics
```

---

## 🏗️ Module Breakdown

### **MODULE 1: HOME/OVERVIEW** (Default Tab)

```
┌─────────────────────────────────────────────────┐
│              HOME DASHBOARD                      │
│                                                  │
│  [Quick Stats Row]                               │
│  ┌─────────┬─────────┬─────────┬─────────┐     │
│  │ Rooms   │Boarders │ Pending │ Paid    │     │
│  │ 48      │ 124     │ ₱5,400  │₱82,600  │     │
│  └─────────┴─────────┴─────────┴─────────┘     │
│                                                  │
│  [Recent Activity]                               │
│  • Latest boarders                               │
│  • Recent payments                               │
│  • Pending invoices                              │
│                                                  │
│  [Quick Actions]                                 │
│  • Add New Boarder                               │
│  • Create Invoice                                │
│  • Record Payment                                │
│  • View Reports                                  │
└─────────────────────────────────────────────────┘
```

**Features:**
- ✅ Real-time statistics
- ✅ Quick action buttons
- ✅ Recent activity feed

---

### **MODULE 2: ROOMS MANAGEMENT**

```
┌─────────────────────────────────────────────────┐
│              ROOMS MODULE                        │
│                                                  │
│  [Action Bar]                                    │
│  [+ Add Room] [📥 Import] [📤 Export]           │
│                                                  │
│  [Excel-Style Table]                             │
│  ┌────┬──────────┬────────┬──────────┬────────┐│
│  │ ID │ Room #   │ Beds   │ Occupied │ Rate   ││
│  ├────┼──────────┼────────┼──────────┼────────┤│
│  │ 1  │ Room 101 │ 4      │ 3        │ ₱3,000 ││
│  │ 2  │ Room 102 │ 2      │ 2        │ ₱2,500 ││
│  │ ... (scroll for more)                       ││
│  │    │          │ [Edit] │ [Delete] │        ││
│  └────┴──────────┴────────┴──────────┴────────┘│
└─────────────────────────────────────────────────┘
```

**CRUD Operations:**

**CREATE (Add Room)**
```
[+ Add Room Button]
    ↓
┌─────────────────────────────┐
│     Add New Room Dialog      │
├─────────────────────────────┤
│ • Room Number (required)     │
│ • Floor (number)             │
│ • Number of Beds (required)  │
│ • Monthly Rate (required)    │
│ • Status (Available/Full)    │
│                              │
│ [Cancel] [Save Room]         │
└─────────────────────────────┘
    ↓
Room added to table & localStorage
```

**READ (View Rooms)**
- ✅ Table displays all rooms
- ✅ Shows ID, Number, Beds, Occupied count, Rate
- ✅ Auto-calculates occupied beds from boarders

**UPDATE (Edit Room)**
```
[Edit Icon] in row
    ↓
┌─────────────────────────────┐
│     Edit Room Dialog         │
├─────────────────────────────┤
│ Pre-filled form with data    │
│ [Cancel] [Save Changes]      │
└─────────────────────────────┘
    ↓
Room updated in table & localStorage
```

**DELETE (Remove Room)**
```
[Delete Icon] in row
    ↓
Confirmation: "Are you sure?"
    ↓
[Cancel] [Delete]
    ↓
Room removed + Boarders moved to "No Room"
```

**Special Features:**
- ✅ Export to CSV
- ✅ Import from CSV
- ✅ Global search filters table
- ✅ Auto-updates occupied count when boarders change

---

### **MODULE 3: BOARDERS MANAGEMENT**

```
┌─────────────────────────────────────────────────┐
│            BOARDERS MODULE                       │
│                                                  │
│  [Action Bar]                                    │
│  [+ Add Boarder] [📥 Import] [📤 Export]        │
│                                                  │
│  [Excel-Style Table]                             │
│  ┌────┬────────┬────────┬──────────┬──────────┐│
│  │ ID │ Name   │ Room   │ Contact  │ Status   ││
│  ├────┼────────┼────────┼──────────┼──────────┤│
│  │ 1  │ John D │Rm 101  │ 09xx...  │ Active   ││
│  │ 2  │ Jane S │Rm 102  │ 09xx...  │ Active   ││
│  │ ... (scroll for more)                       ││
│  │    │ [View] │ [Edit] │ [Delete] │          ││
│  └────┴────────┴────────┴──────────┴──────────┘│
└─────────────────────────────────────────────────┘
```

**CRUD Operations:**

**CREATE (Add Boarder)**
```
[+ Add Boarder Button]
    ↓
┌─────────────────────────────┐
│   Add New Boarder Dialog     │
├─────────────────────────────┤
│ • Full Name (required)       │
│ • Contact Number             │
│ • Email                      │
│ • Room Assignment (dropdown) │
│ • Bed Number                 │
│ • Check-in Date              │
│ • Monthly Rate               │
│ • Status (Active/Inactive)   │
│ • Emergency Contact          │
│ • Notes                      │
│                              │
│ [Cancel] [Save Boarder]      │
└─────────────────────────────┘
    ↓
Boarder added → Room occupancy auto-updates
```

**READ (View Boarders)**
- ✅ Table displays all boarders
- ✅ View button shows full details in dialog
- ✅ Filter by status, room

**UPDATE (Edit Boarder)**
```
[Edit Icon] in row
    ↓
Pre-filled form → Save Changes
    ↓
Room occupancy recalculated if room changed
```

**DELETE (Remove Boarder)**
```
[Delete Icon] in row
    ↓
Confirmation → Delete
    ↓
Boarder removed → Room occupancy updated
```

**Special Features:**
- ✅ Assign/change room
- ✅ Track check-in/out dates
- ✅ Emergency contact info
- ✅ Export/Import CSV
- ✅ Search by name, room, contact

---

### **MODULE 4: INVOICES MANAGEMENT**

```
┌─────────────────────────────────────────────────┐
│             INVOICES MODULE                      │
│                                                  │
│  [Action Bar]                                    │
│  [+ Create Invoice] [📋 Bulk Generate]          │
│  [📤 Export]                                     │
│                                                  │
│  [Excel-Style Table]                             │
│  ┌─────┬──────────┬─────────┬────────┬────────┐│
│  │ ID  │ Boarder  │ Amount  │ Due    │ Status ││
│  ├─────┼──────────┼─────────┼────────┼────────┤│
│  │ 001 │ John D   │ ₱3,000  │Jan 1   │ Paid   ││
│  │ 002 │ Jane S   │ ₱2,500  │Jan 1   │Pending ││
│  │ ... (scroll for more)                       ││
│  │     │ [View]   │ [Edit]  │[Delete]│        ││
│  └─────┴──────────┴─────────┴────────┴────────┘│
└─────────────────────────────────────────────────┘
```

**CRUD Operations:**

**CREATE (Single Invoice)**
```
[+ Create Invoice Button]
    ↓
┌─────────────────────────────┐
│   Create Invoice Dialog      │
├─────────────────────────────┤
│ • Select Boarder (dropdown)  │
│ • Invoice Date               │
│ • Due Date                   │
│ • Amount (auto from rate)    │
│ • Description                │
│ • Status (Pending/Paid)      │
│                              │
│ [Cancel] [Create Invoice]    │
└─────────────────────────────┘
    ↓
Invoice created with auto-ID (INV-001)
```

**CREATE (Bulk Generate)**
```
[📋 Bulk Generate Button]
    ↓
┌─────────────────────────────┐
│  Bulk Generate Invoices      │
├─────────────────────────────┤
│ • Select Month & Year        │
│ • Due Date (e.g., 5th)       │
│ • Filter by Room (optional)  │
│ • Filter by Status           │
│                              │
│ Preview: 24 invoices to      │
│ generate (₱72,000 total)     │
│                              │
│ [Cancel] [Generate All]      │
└─────────────────────────────┘
    ↓
Creates invoices for all active boarders
```

**READ (View Invoices)**
- ✅ Table displays all invoices
- ✅ View button shows full invoice details
- ✅ Filter by status, date, boarder

**UPDATE (Edit Invoice)**
```
[Edit Icon] in row
    ↓
Pre-filled form → Update amount, date, status
    ↓
Invoice updated in localStorage
```

**DELETE (Remove Invoice)**
```
[Delete Icon] in row
    ↓
Confirmation → Delete
    ↓
Invoice removed from system
```

**Special Features:**
- ✅ Auto-generates invoice numbers (INV-001, INV-002...)
- ✅ Links to boarder data
- ✅ Status tracking (Pending, Paid, Overdue)
- ✅ Bulk generation for monthly billing
- ✅ Export to CSV

---

### **MODULE 5: PAYMENTS MANAGEMENT**

```
┌─────────────────────────────────────────────────┐
│             PAYMENTS MODULE                      │
│                                                  │
│  [Action Bar]                                    │
│  [+ Record Payment] [📤 Export]                 │
│                                                  │
│  [Excel-Style Table]                             │
│  ┌─────┬──────────┬─────────┬─────────┬───────┐│
│  │ ID  │ Boarder  │ Amount  │ Date    │Method ││
│  ├─────┼──────────┼─────────┼─────────┼───────┤│
│  │ 1   │ John D   │ ₱3,000  │Jan 1    │ Cash  ││
│  │ 2   │ Jane S   │ ₱2,500  │Jan 2    │GCash  ││
│  │ ... (scroll for more)                       ││
│  │     │ [View]   │ [Edit]  │ [Delete]│       ││
│  └─────┴──────────┴─────────┴─────────┴───────┘│
└─────────────────────────────────────────────────┘
```

**CRUD Operations:**

**CREATE (Record Payment)**
```
[+ Record Payment Button]
    ↓
┌─────────────────────────────┐
│   Record Payment Dialog      │
├─────────────────────────────┤
│ • Select Boarder (dropdown)  │
│ • Select Invoice (dropdown)  │
│   └── Shows pending invoices │
│ • Amount (required)          │
│ • Payment Date               │
│ • Payment Method:            │
│   - Cash                     │
│   - Bank Transfer            │
│   - GCash                    │
│   - PayMaya                  │
│   - Other                    │
│ • Reference Number           │
│ • Notes                      │
│                              │
│ [Cancel] [Record Payment]    │
└─────────────────────────────┘
    ↓
Payment saved → Invoice status auto-updates
```

**Smart Invoice Update:**
```
When payment recorded:
├── If payment amount = invoice amount
│   └── Invoice status → "Paid"
├── If payment amount < invoice amount
│   └── Invoice status → "Partially Paid"
└── If payment amount > invoice amount
    └── Invoice status → "Overpaid"
```

**READ (View Payments)**
- ✅ Table displays all payments
- ✅ View button shows full payment details
- ✅ Filter by date, method, boarder

**UPDATE (Edit Payment)**
```
[Edit Icon] in row
    ↓
Pre-filled form → Update details
    ↓
Payment updated → Invoice status recalculated
```

**DELETE (Remove Payment)**
```
[Delete Icon] in row
    ↓
Confirmation → Delete
    ↓
Payment removed → Invoice status reverted
```

**Special Features:**
- ✅ Auto-links to invoices
- ✅ Multiple payment methods
- ✅ Reference number tracking
- ✅ Auto-updates invoice status
- ✅ Export to CSV
- ✅ Date range filtering

---

### **MODULE 6: ANALYTICS**

```
┌─────────────────────────────────────────────────┐
│              ANALYTICS MODULE                    │
│                                                  │
│  [Key Metrics Row]                               │
│  ┌──────────┬──────────┬──────────┬──────────┐ │
│  │ Revenue  │ Occupancy│ Payments │Outstanding││
│  │ ₱88,000  │ 87%      │ ₱82,600  │ ₱5,400   ││
│  └──────────┴──────────┴──────────┴──────────┘ │
│                                                  │
│  [Revenue Chart]                                 │
│  ┌────────────────────────────────────────────┐ │
│  │  Bar Chart: Monthly Revenue by Room        │ │
│  │  📊 Shows income breakdown                  │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  [Occupancy Chart]                               │
│  ┌────────────────────────────────────────────┐ │
│  │  Line Chart: Occupancy Rate Over Time      │ │
│  │  📈 Tracks bed utilization                  │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  [Payment Methods]                               │
│  ┌────────────────────────────────────────────┐ │
│  │  Pie Chart: Payment Distribution           │ │
│  │  🥧 Cash, GCash, Bank, etc.                │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  [Invoice Status]                                │
│  ┌────────────────────────────────────────────┐ │
│  │  Donut Chart: Paid vs Pending              │ │
│  │  🍩 Status breakdown                        │ │
│  └────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────┘
```

**Features:**
- ✅ Real-time calculations
- ✅ Interactive charts (Recharts)
- ✅ Revenue analysis
- ✅ Occupancy tracking
- ✅ Payment method distribution
- ✅ Invoice status overview

---

## 🔗 Data Relationships

### **How Data Connects:**

```
ROOMS
  ↓ (has many)
BOARDERS
  ↓ (has many)
INVOICES
  ↓ (has many)
PAYMENTS
```

### **Detailed Relationships:**

**1. ROOM ↔ BOARDER**
```
Room { id, number, beds, occupied }
    ↓
Boarder { id, name, roomId }
    ↑
When boarder is added/removed:
→ Room.occupied auto-updates
→ Room status changes (Available/Full)
```

**2. BOARDER ↔ INVOICE**
```
Boarder { id, name, monthlyRate }
    ↓
Invoice { id, boarderId, amount, status }
    ↑
When invoice is created:
→ Links to boarder via boarderId
→ Amount defaults to boarder.monthlyRate
```

**3. INVOICE ↔ PAYMENT**
```
Invoice { id, amount, status: "Pending" }
    ↓
Payment { id, invoiceId, amount }
    ↑
When payment is recorded:
→ Links to invoice via invoiceId
→ Invoice.status auto-updates:
   • Paid (if full amount)
   • Partially Paid (if partial)
   • Overpaid (if excess)
```

### **Cascade Effects:**

**Deleting a Room:**
```
Delete Room → All boarders in room moved to "No Room"
           → Occupancy recalculated
           → No invoices affected
```

**Deleting a Boarder:**
```
Delete Boarder → Room occupancy decreased
              → Existing invoices remain (historical)
              → Existing payments remain (historical)
```

**Deleting an Invoice:**
```
Delete Invoice → Linked payments remain (unlinked)
              → Can be manually deleted if needed
```

**Deleting a Payment:**
```
Delete Payment → Invoice status reverts to "Pending"
              → Room/boarder data unchanged
```

---

## 🔐 Authentication Flow

### **localStorage Structure:**

```javascript
localStorage = {
  // User Authentication
  "bhousekeeper_users": [
    {
      name: "John Doe",
      email: "john@example.com",
      password: "password123"
    }
  ],
  
  "bhousekeeper_current_user": {
    name: "John Doe",
    email: "john@example.com"
  },
  
  "bhousekeeper_remembered_user": "john@example.com",
  
  // Application Data
  "bhousekeeper_rooms": [...],
  "bhousekeeper_boarders": [...],
  "bhousekeeper_invoices": [...],
  "bhousekeeper_payments": [...]
}
```

### **Session Flow:**

```
Login Success
    ↓
Store current_user in localStorage
    ↓
Dashboard loads user data
    ↓
Display username in header
    ↓
Logout
    ↓
Clear current_user
    ↓
Redirect to Landing Page
```

---

## 🎯 Complete User Journey

### **New Owner Flow:**

```
1. Landing Page
   ↓ Click "Get Started"
   
2. Login Page (Signup Mode)
   ↓ Fill form (Name, Email, Password)
   ↓ Click "Create Account"
   
3. Success Message
   ↓ Auto-switch to Login Mode (2 sec)
   
4. Login Page (Login Mode)
   ↓ Enter credentials
   ↓ Click "Log In"
   
5. Dashboard (Home)
   ↓ See overview
   
6. Add First Room
   ↓ Rooms tab → Add Room
   
7. Add First Boarder
   ↓ Boarders tab → Add Boarder
   
8. Generate Invoice
   ↓ Invoices tab → Create Invoice
   
9. Record Payment
   ↓ Payments tab → Record Payment
   
10. View Analytics
    ↓ Analytics tab → See charts
    
11. Logout
    ↓ Back to Landing Page
```

### **Returning Owner Flow:**

```
1. Landing Page
   ↓ Click "Get Started"
   
2. Login Page
   ↓ Email auto-filled (if remembered)
   ↓ Enter password
   ↓ Click "Log In"
   
3. Dashboard
   ↓ All data persisted
   ↓ Continue managing
```

---

## 📊 Data Operations Summary

### **CREATE Operations:**
| Module    | Action            | Result                          |
|-----------|-------------------|---------------------------------|
| Rooms     | Add Room          | New room in table               |
| Boarders  | Add Boarder       | New boarder + room update       |
| Invoices  | Create Invoice    | Single invoice                  |
| Invoices  | Bulk Generate     | Multiple invoices               |
| Payments  | Record Payment    | New payment + invoice update    |

### **READ Operations:**
| Module    | Action            | Result                          |
|-----------|-------------------|---------------------------------|
| All       | View Table        | Display all records             |
| All       | Global Search     | Filter across modules           |
| All       | View Details      | Show full record info           |
| Analytics | View Charts       | Visual data representation      |

### **UPDATE Operations:**
| Module    | Action            | Result                          |
|-----------|-------------------|---------------------------------|
| Rooms     | Edit Room         | Update room data                |
| Boarders  | Edit Boarder      | Update + recalc occupancy       |
| Invoices  | Edit Invoice      | Update invoice data             |
| Payments  | Edit Payment      | Update + recalc invoice         |

### **DELETE Operations:**
| Module    | Action            | Result                          |
|-----------|-------------------|---------------------------------|
| Rooms     | Delete Room       | Remove + move boarders          |
| Boarders  | Delete Boarder    | Remove + update occupancy       |
| Invoices  | Delete Invoice    | Remove invoice record           |
| Payments  | Delete Payment    | Remove + revert invoice status  |

---

## 🚀 Quick Reference

### **Primary Navigation:**
```
Landing → Login → Dashboard → [6 Modules] → Logout → Landing
```

### **Module Access:**
```
Dashboard Tabs (Administrator only):
├── Home (Overview)
├── Rooms (CRUD)
├── Boarders (CRUD)
├── Invoices (CRUD + Bulk)
├── Payments (CRUD + Auto-link)
└── Analytics (Read-only)
```

### **Global Features:**
```
Available Everywhere:
├── Global Search (Header)
├── User Display (Header)
├── Logout Button (Header)
├── Export CSV (Most modules)
└── Import CSV (Rooms, Boarders)
```

---

## 📱 Responsive Design

The app is fully responsive:
- ✅ Desktop: Full table view with all columns
- ✅ Tablet: Condensed table, touch-friendly
- ✅ Mobile: Card view, swipe gestures

---

## 🎨 Design System

**Colors:**
- Primary: `#a8c0f0` (Blue)
- Secondary: `#c5a8f0` (Purple)
- Success: `#7dd3a0` (Green)
- Warning: `#f5c97a` (Orange)
- Danger: `#f5a097` (Red)
- Neutral: `#5c5470` (Dark Purple)

**Components:**
- Excel-style tables with gradient headers
- Rounded corners (12px-16px)
- Smooth animations (Motion/React)
- Glassmorphism effects
- Shadow elevation

---

## 💾 Data Persistence

All data is stored in **browser localStorage** (Mock) or **MySQL Backend**:
- ✅ Survives page refreshes
- ✅ Privacy-focused
- ✅ Instant load times
- ❌ Cleared if browser data is cleared (unless synced to backend)

---

## 🔄 Real-time Updates

**Auto-updating features:**
1. Room occupancy when boarders change
2. Invoice status when payments recorded
3. Analytics charts when data changes
4. Total calculations in all modules

---

## 🎯 Success Metrics

**Owner can:**
- ✅ Sign up and log in
- ✅ Add/edit/delete rooms
- ✅ Add/edit/delete boarders
- ✅ Create invoices (single + bulk)
- ✅ Record payments
- ✅ View analytics
- ✅ Export data
- ✅ Search globally
- ✅ Navigate seamlessly

---

## 📞 Support Information

For questions or issues:
- Check this flow document
- Review database data
- Test with admin account
- Verify browser compatibility

---

**End of User Flow Documentation**
*Last Updated: December 23, 2025*
*Version: 1.1*
