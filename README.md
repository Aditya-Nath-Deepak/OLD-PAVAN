# Web Technology Lab Exam - All Problems

## Overview
This repository contains 30 web technology problem implementations organized in separate folders.

## Problem List

### Spring Boot Applications
- **Problem_01**: Student CRUD with JPA and MySQL
- **Problem_15**: Electricity Bill Calculator
- **Problem_21**: VIT Result System (with React frontend)
- **Problem_24**: Online Bookstore
- **Problem_30**: Employee REST API (JSON)

### PHP Applications
- **Problem_02**: Employee Records Management
- **Problem_04**: Restaurant Order Management
- **Problem_06**: Currency Converter (Dollar to Rupee)
- **Problem_10**: String Operations (uppercase, lowercase, ucfirst, ucwords)
- **Problem_11**: Complaint System (Student + Admin)
- **Problem_12**: Student CRUD with Validation
- **Problem_20**: Electricity Bill Calculator
- **Problem_22**: VIT Result System
- **Problem_26**: Login Module with Cookies
- **Problem_27**: Attendance System
- **Problem_28**: Agriculture Shopping System
- **Problem_29**: Session Limit (Max 3 concurrent sessions)

### React Applications
- **Problem_05**: Currency Converter
- **Problem_08**: Complaint System (with Node.js backend)
- **Problem_19**: Electricity Bill Calculator
- **Problem_21**: VIT Result System (with Spring Boot backend)
- **Problem_23**: VIT Result System (with Node.js backend)
- **Problem_25**: Online Bookstore (with Node.js/MongoDB)

### HTML/CSS/JavaScript
- **Problem_03**: Responsive Layout with Color Changing Section
- **Problem_07**: Responsive Chessboard
- **Problem_09**: Calculator
- **Problem_13**: jQuery List Copy Demo
- **Problem_16**: CV with Video Background
- **Problem_17**: Bootstrap Tabs (VIT Courses)
- **Problem_18**: Array Operations (Search & Sort)

### Node.js Applications
- **Problem_14**: Electricity Bill Calculator

## Setup Instructions

### For Spring Boot Projects
1. Install Java 17+ and Maven
2. Create MySQL databases as per schema files
3. Update application.properties with your credentials
4. Run: `mvn spring-boot:run`

### For PHP Projects
1. Install XAMPP/WAMP
2. Place files in htdocs folder
3. Import database schemas from .sql files
4. Access via http://localhost/

### For React Projects
1. Install Node.js
2. Run: `npm install`
3. Run: `npm start`

### For Node.js Projects
1. Install Node.js
2. Run: `npm install`
3. Run: `node server.js`

## Database Setup
Run the database_schemas.sql file to create all required databases and tables.

## Notes
- All implementations are basic and satisfy the problem requirements
- MySQL default credentials used: root/root (update as needed)
- React apps may need additional setup for production builds
- Spring Boot apps use embedded Tomcat server
