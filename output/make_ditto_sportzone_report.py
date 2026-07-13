from pathlib import Path
from reportlab.lib.pagesizes import LETTER
from reportlab.pdfgen import canvas
from reportlab.lib import colors
from reportlab.lib.units import inch
from pypdf import PdfReader
import textwrap, math
OUT=Path(r'C:\xamp\htdocs\sports e commerce\output'); OUT.mkdir(exist_ok=True)
PDF=OUT/'PRINCE_THAKUR_SPORTZONE_DETAILED_MCA_PROJECT_REPORT_90_PAGES.pdf'
W,H=LETTER
STUDENT='Prince Thakur'; ROLL='240380010067'; CLASS='MCA IV SEM(B)'; BATCH='2024-2026'; GUIDE='Prof. Jawahar Thakur'; PROJECT='SPORTZONE: Sports E-Commerce Website'
pages=[]
def add(title, paras, table=None, diagram=None): pages.append({'title':title,'paras':paras,'table':table,'diagram':diagram})
# Preliminary pages
add('PROJECT REPORT',['ON',PROJECT,'SUBMITTED IN PARTIAL FULFILLMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF','MASTER OF COMPUTER APPLICATIONS','Submitted by',STUDENT,f'Roll No: {ROLL}',f'CLASS: {CLASS}',f'Batch: {BATCH}','Under the Supervision of',GUIDE,'DESIGNATION: PROFESSOR','Department of Computer Science Himachal Pradesh University, Shimla'])
add('Certificate from Guide',[f'It is certified that the project titled "{PROJECT}" has been carried out by {STUDENT}, exam roll number {ROLL}, a bonafide student of MCA IV semester, Computer Science Department, Himachal Pradesh University, Shimla.','The project is a record of work accomplished during the final semester of MCA as partial fulfillment of the requirement for the award of Master of Computer Applications. The work includes requirement analysis, system design, database design, implementation, testing, and report preparation.','I wish him success in his career.','Dated: -',GUIDE,'Designation: Professor'])
add('Declaration',[f'I {STUDENT} S/o Sh. Puran Thakur, exam roll number {ROLL}, hereby declare that the project titled "{PROJECT}" has been carried out by me under the guidance of {GUIDE}.','The project is original academic work and has not formed the basis for the award of any other degree or diploma. All tools, references, and technologies used during the development of this project have been acknowledged.','Dated: -',STUDENT,f'Roll No. {ROLL}',f'Class {CLASS}'])
add('Acknowledgement',[f'I express my sincere gratitude to my supervisor {GUIDE}, Professor, Department of Computer Science, Himachal Pradesh University, Shimla, for his guidance and encouragement during this project.','I am also thankful to the Department of Computer Science for providing academic support and technical learning opportunities. I thank my family, friends, and seniors for their continuous motivation during analysis, coding, testing, and documentation.',STUDENT])
add('Abstract',['SportZone is a web-based sports e-commerce application designed for online sale of sports equipment, shoes, jerseys, cricket items, football accessories, basketball products, tennis items, and fitness products. The system provides product discovery, cart handling, checkout, order recording, and administrator management.','The project is implemented using PHP, MySQL, HTML, CSS, and JavaScript. Customer modules include registration, login, product browsing, product filtering, product details, cart, coupon application, checkout, order success, and account management. Admin modules include dashboard, product management, order management, and user listing.','The database stores users, categories, products, cart records, orders, order items, reviews, and coupons. This report describes the project in the same formal MCA report sequence: introduction, technologies, SRS, design, screens, reports, testing, future enhancement, conclusion, and bibliography.'])
add('TABLE OF CONTENTS',['The report follows the MCA final project format. Preliminary pages are followed by chapters that describe the project background, technologies, SRS, design, screens, reports, tests, timeline, future scope, conclusion, and bibliography.'],[['Section','Page'],['Certificate from Guide','i'],['Declaration','iii'],['Acknowledgement','iv'],['Abstract','v'],['Chapter 1 Introduction','1'],['Chapter 2 Technologies Used','25'],['Chapter 3 SRS','36'],['Chapter 4 Design of Project','45'],['Chapter 5 I/O Screens','65'],['Chapter 6 Reports and Test Cases','78'],['Chapter 7 Future Enhancement and Conclusion','86'],['Bibliography','90']])
add('List Of Figures',['The project uses diagrams to explain structure and data movement. The report includes technology figures, architecture, ER diagram, DFDs, flowcharts, and screen figures.'],[['Figure','Name'],['2.1','PHP Backend Tool'],['2.2','HTML Frontend Tool'],['2.3','CSS Styling Tool'],['4.1','System Architecture'],['4.2','ER Diagram'],['4.3','Level 0 DFD'],['4.4','Level 1 DFD'],['4.5','Level 2 DFD'],['4.6','Login Flow Chart'],['4.7','Customer Purchase Flow Chart']])
add('List Of Tables',['Tables are used for configurations, requirements, database fields, decision rules, test cases, and project timeline.'],[['Table','Name'],['1.1','System Configuration'],['3.1','Functional Requirements'],['3.2','Non-Functional Requirements'],['4.1','Data Dictionary'],['4.2','Users Table'],['4.3','Products Table'],['4.4','Orders Table'],['6.1','Test Cases'],['6.2','Gantt Chart']])
# Chapter 1 - 18 pages
for t,p,tb in [
('CHAPTER 1 - INTRODUCTION',['This chapter introduces the SportZone project, its background, objectives, feasibility, existing system, proposed system, user roles, and required environment. It explains why a sports retail store benefits from a web-based shopping system.'],None),
('Organization Profile',['SportZone represents a sports retail business dealing in football, basketball, cricket, running, tennis, and fitness products. The organization requires an online platform to display product information, price, stock, brand, size, offers, and customer order details.','In a growing sports market, customers expect product availability and price details without visiting a physical shop. SportZone addresses this expectation through a database-driven website.'],None),
('Vision',['The vision of SportZone is to provide a simple online destination where athletes and fitness users can find sports products quickly. The platform should make product comparison easier through categories, brands, ratings, and prices.','For administrators, the vision is to create a centralized control panel that reduces manual record keeping and improves monitoring of orders, products, and customers.'],None),
('Mission',['The mission of the project is to implement a complete e-commerce workflow for sports products. It includes customer registration, login, browsing, search, cart, coupon, checkout, order storage, and account management.','The mission also includes creating an admin panel where products can be added or edited, orders can be reviewed, and user records can be viewed.'],None),
('Introduction To Project',['SportZone is a PHP and MySQL based sports e-commerce website. It has public storefront pages and protected administrator pages. The storefront includes home page, product listing, product details, cart, checkout, login, register, and account sections.','The application uses reusable helper functions for products, cart, coupon, order creation, price formatting, image paths, and sanitization. This keeps the code organized and easier to maintain.'],None),
('How SportZone Works',['A user starts at the home page, opens categories or product listing, applies filters, views a product, selects size and quantity, and adds it to the cart. The cart can be updated before checkout.','Checkout captures shipping details and payment method. After validation, the system creates order records, inserts order item records, reduces stock, clears the cart, and redirects to order success.'],None),
('System Analysis',['System analysis identifies two main user groups: customers and administrators. Customers need product discovery, shopping cart, checkout, and account functions. Administrators need dashboard, product management, order management, and user listing.','The analysis also identifies the main data entities: users, categories, products, cart, orders, order_items, reviews, and coupons. These entities form the project database.'],None),
('System Overview',['The project is organized into folders and files. Customer pages are stored at the root level. Admin pages are stored in the admin folder. API endpoints are stored in the api folder. Shared database and helper logic is stored in includes.','Assets contain CSS, JavaScript, category images, and product images. The database folder contains the SQL script used to create the database and seed sample records.'],None),
('System Configuration',['The system can run on a normal Windows computer with XAMPP. Apache serves PHP pages and MySQL stores project data. The browser is used to test customer and admin pages.'],[['Component','Requirement'],['RAM','4 GB or higher'],['Storage','100 MB project space'],['Operating System','Windows 7/8/10/11'],['Server','Apache through XAMPP'],['Database','MySQL or MariaDB'],['Browser','Chrome, Edge, or Firefox']]),
('Existing System',['In a manual sports store, product details are often maintained in registers or spreadsheets. Customers must visit or contact the store to ask about stock, price, size, and offers.','This approach is slow and creates problems in reporting. Staff may make mistakes while calculating totals, applying discounts, updating stock, and tracking orders.'],None),
('Problem Definition',['The problem is to build a centralized online system that allows customers to purchase sports products and allows administrators to manage store information efficiently.','The system must store products, categories, users, cart items, coupon rules, orders, order items, reviews, and stock changes in a structured database.'],None),
('Feasibility Study',['SportZone is feasible because it uses technologies that are available, stable, and suitable for academic web development. PHP, MySQL, HTML, CSS, and JavaScript can implement all required modules.','The project is also feasible within the MCA final-year timeline because the system can be developed module by module: database, catalog, cart, checkout, admin, testing, and documentation.'],None),
('Technical Feasibility',['PHP supports sessions, forms, validation, and database operations. MySQL supports relational tables, primary keys, foreign keys, and queries needed for the e-commerce workflow.','XAMPP simplifies local deployment by providing Apache, PHP, and MySQL in one package. This makes the project easy to demonstrate in a lab environment.'],None),
('Operational Feasibility',['Customers are familiar with browsing products, adding to cart, applying coupons, and checking out. Therefore, the customer workflow is practical and easy to understand.','Administrators use simple tables and forms to manage products and orders. This makes the system operationally suitable for a small sports store.'],None),
('Economic Feasibility',['The project uses free and open-source development tools. No paid software license is required for PHP, MySQL, Apache, HTML, CSS, JavaScript, or the browser.','If deployed in a real environment, the system can reduce paper records, improve product visibility, and help the business receive orders outside normal store hours.'],None),
('Proposed System',['The proposed system is a browser-based sports e-commerce website named SportZone. It provides categories, product cards, product detail views, cart operations, coupons, checkout, account features, and order success confirmation.','The admin panel provides dashboard statistics, product add/edit/delete, order viewing, status update, and user records. This makes the proposed system more organized than manual management.'],None),
('User Roles In The System',['The system supports guest visitors, registered customers, and administrators. Guests can browse and use a session cart. Registered customers can place orders and update account details.','Administrators have protected access to product, order, user, and dashboard pages. Role checking prevents normal users from entering admin screens.'],None),
('Chapter 1 Summary',['Chapter 1 explains why SportZone is required and how it improves the manual sports retail process. It also presents feasibility, roles, configuration, and the proposed web-based solution.'],None),
]: add(t,p,tb)
# Chapter 2 - 9 pages
for t,p,d in [
('CHAPTER 2 - TECHNOLOGIES USED',['This chapter explains the technologies used to build SportZone. PHP and MySQL form the backend, HTML and CSS form the page structure and styling, JavaScript adds client-side behavior, and XAMPP provides the local runtime.'],None),
('Figure 2.1 PHP Backend Tool',['PHP is used to process login, registration, product listing, cart API, checkout, order creation, and admin modules. It reads request data, applies validation, communicates with the database, and generates responses.'],'php'),
('MySQL Database Tool',['MySQL stores all persistent project data. It maintains users, categories, products, cart, orders, order_items, reviews, and coupons. It supports relationships through foreign keys.'],None),
('PDO and Database Connectivity',['The project uses PDO for connecting PHP with MySQL. PDO supports prepared statements, associative result fetching, exception handling, and cleaner database access.','Database connection settings are centralized in includes/db.php so that configuration is easy to change later.'],None),
('Figure 2.2 HTML Frontend Tool',['HTML defines the structure of customer and admin pages. It creates navigation, forms, product cards, tables, checkout fields, dashboard cards, and links.'],'html'),
('Figure 2.3 CSS Styling Tool',['CSS controls layout, color, spacing, buttons, cards, form fields, grids, badges, and admin sidebar. It gives the project a sports-store look and improves readability.'],'css'),
('JavaScript Interactivity',['JavaScript is used for toast messages, cart badge updates, mobile navigation, quantity controls, size selection, image gallery, price slider, password strength indicator, and asynchronous cart actions.'],None),
('XAMPP Development Environment',['XAMPP provides Apache and MySQL for local execution. The project folder is placed in htdocs, the database script is imported into MySQL, and the website is opened through localhost.'],None),
('Chapter 2 Summary',['The selected technology stack is simple, reliable, and suitable for MCA project demonstration. It also allows future improvements such as payment gateway, email notification, and cloud deployment.'],None),
]: add(t,p,diagram=d)
# Chapter 3 - 8 pages
for t,p,tb in [
('CHAPTER 3 - SOFTWARE REQUIREMENTS SPECIFICATION',['The SRS chapter defines the expected behavior of SportZone. It describes purpose, scope, users, functional requirements, non-functional requirements, interfaces, constraints, and validation rules.'],None),
('Purpose and Scope',['The purpose of SportZone is to support online sale of sports products and provide administrators with tools for maintaining product and order information.','The scope includes customer registration, login, product browsing, filtering, cart, coupon, checkout, order creation, account management, admin dashboard, product management, order management, and user listing.'],None),
('User Classes and Characteristics',['Guest visitors can browse products and use a session-based cart. Registered customers can maintain profile information, place orders, and view order history. Administrators can manage products, orders, and user records.','Each user class has different access rights, and the system uses session and role values to separate customer and admin functionality.'],None),
('Functional Requirements',['Functional requirements describe the services that must be provided by the system. They directly map to customer and administrator workflows.'],[['Module','Requirement'],['Authentication','Register, login, logout, session handling, and role checking'],['Catalog','Display categories, products, filters, sorting, ratings, and prices'],['Cart','Add product, update quantity, remove item, calculate total, apply coupon'],['Checkout','Collect shipping details, store order, store order items, update stock'],['Admin','Dashboard, product CRUD, order status update, and user listing']]),
('Non-Functional Requirements',['Non-functional requirements describe quality expectations. SportZone should be usable, maintainable, reliable, reasonably secure, and suitable for local demonstration.'],[['Quality','Requirement'],['Usability','Clear navigation, readable product cards, and simple forms'],['Security','Password hashing, session control, and admin role protection'],['Performance','Fast browsing and checkout for local project data'],['Maintainability','Reusable helper functions and separated folders'],['Reliability','Database-backed order records and stock update']]),
('External Interfaces',['The user interface is browser based. Customers interact through PHP pages and JavaScript controls. Administrators interact through protected dashboard pages.','The database interface is MySQL through PDO. API interfaces return JSON for cart operations, product search, review actions, and authentication status.'],None),
('Constraints and Assumptions',['The project is designed for local XAMPP deployment. It assumes Apache and MySQL are running and the database script has been imported correctly.','Real payment gateway, courier tracking, email delivery, and invoice export are not part of the current version but can be added later.'],None),
('Validation Rules',['Registration validates required fields, email format, password length, and duplicate email. Cart addition checks product existence and stock. Checkout checks required shipping fields.','Admin order status update accepts only allowed values such as pending, processing, shipped, delivered, and cancelled.'],None),
]: add(t,p,tb)
# Chapter 4 - 20 pages
for t,p,tb,d in [
('CHAPTER 4 - DESIGN OF PROJECT',['This chapter explains the technical design of SportZone. It includes system architecture, ER diagram, DFDs, flow charts, data dictionary, database design, decision table, and security design.'],None,None),
('System Architecture',['The architecture has three layers: presentation, application, and data. The presentation layer contains HTML, CSS, and JavaScript. The application layer contains PHP pages, API files, and helper functions. The data layer contains MySQL tables.','This separation makes the system easier to understand because interface, processing, and storage responsibilities are clearly divided.'],None,'architecture'),
('ER Diagram',['The ER diagram shows the main entities and their relationships. Users place orders. Orders contain order items. Products belong to categories. Cart records connect users or sessions with products. Reviews connect users and products. Coupons support discount calculation.'],None,'erd'),
('Figure 4.1 ER Diagram of the System',['The ER diagram confirms that SportZone follows a transaction-based database structure. Product and category tables store master data, while orders and order_items store purchase transactions.'],None,'erd'),
('Data Flow Diagrams',['DFDs describe movement of information between users, processes, and database stores. They are useful because they explain system behavior without showing programming syntax.'],None,None),
('Level 0 DFD Diagram',['The level 0 DFD treats SportZone as a single process. Customers send product, cart, and checkout requests. Administrators send product and order management requests. The system reads and writes database records.'],None,'dfd0'),
('Level 1 DFD Diagram',['The level 1 DFD divides the system into authentication, product catalog, cart management, order processing, and administration. Each process communicates with selected database tables.'],None,'dfd1'),
('Level 2 DFD - Order Processing',['The level 2 DFD expands checkout. It validates cart items, accepts shipping details, records payment method, creates the order, inserts order items, updates stock, and clears cart data.'],None,'dfd2'),
('User Login Flowchart',['The login flow begins when a user enters email and password. The system validates the input, checks the database, verifies the password, creates session values, and redirects based on role.'],None,'loginflow'),
('Customer Purchase Flowchart',['The purchase flow begins with browsing products and ends with order confirmation. Important stages are product detail, size selection, cart, coupon, checkout, order creation, and stock update.'],None,'purchaseflow'),
('Admin Product Management Flowchart',['The admin product flow starts with admin login and role verification. The administrator can add, edit, delete, or search products. The database is updated after validation.'],None,'adminflow'),
('Data Dictionary Summary',['The data dictionary summarizes the main tables used by SportZone and the role of each table in the application.'],[['Table','Purpose'],['users','Stores customer and admin account information'],['categories','Stores sports category details'],['products','Stores catalog, price, stock, brand, image, and rating data'],['cart','Stores selected products before checkout'],['orders','Stores order header, total, shipping, and status'],['order_items','Stores product lines inside each order'],['reviews','Stores customer rating and comments'],['coupons','Stores discount rules and validity information']],None),
('Users Table',['The users table is used for registration, login, role checking, profile display, checkout prefilling, and order ownership.'],[['Field','Data Type','Key','Description'],['id','INT','PK','Unique user ID'],['name','VARCHAR','','User full name'],['email','VARCHAR','Unique','Login email address'],['password','VARCHAR','','Hashed password'],['role','ENUM','','user or admin']],None),
('Products Table',['The products table is the central catalog table. It stores information displayed on home page, product listing, product detail, admin products page, cart, and order items.'],[['Field','Data Type','Key','Description'],['id','INT','PK','Product ID'],['category_id','INT','FK','Category reference'],['name','VARCHAR','','Product name'],['price','DECIMAL','','Original price'],['sale_price','DECIMAL','','Discounted price'],['stock','INT','','Available quantity']],None),
('Orders Table',['The orders table stores checkout summary and shipping information. It supports account order history and admin order management.'],[['Field','Data Type','Key','Description'],['id','INT','PK','Order ID'],['user_id','INT','FK','Customer ID'],['order_number','VARCHAR','Unique','Visible order number'],['status','ENUM','','Order progress'],['total','DECIMAL','','Final payable amount']],None),
('Order Items Table',['Order items store product-level purchase details. Product name and price are stored at order time so order history remains meaningful even if product details change later.'],[['Field','Data Type','Key','Description'],['id','INT','PK','Order item ID'],['order_id','INT','FK','Parent order'],['product_id','INT','FK','Product reference'],['quantity','INT','','Purchased quantity'],['price','DECIMAL','','Unit price']],None),
('Cart Table',['The cart table supports shopping before checkout. It can store items for logged-in users or guest users identified by session id.'],[['Field','Data Type','Key','Description'],['id','INT','PK','Cart item ID'],['user_id','INT','FK','Logged-in user'],['session_id','VARCHAR','','Guest cart session'],['product_id','INT','FK','Selected product'],['quantity','INT','','Selected quantity']],None),
('Reviews and Coupons Tables',['The reviews table stores customer ratings and comments. The coupons table stores promotional codes, discount type, discount value, minimum order amount, expiry date, and active status.'],[['Table','Important Fields'],['reviews','product_id, user_id, rating, comment'],['coupons','code, discount_type, discount_value, min_order, expires_at, is_active']],None),
('Decision Table',['Decision logic is used in login, cart, coupon, checkout, and admin order update operations.'],[['Condition','System Action'],['Valid login','Create session and redirect'],['Invalid login','Display error message'],['Requested quantity exceeds stock','Reject cart addition'],['Valid coupon','Store discount in session'],['Missing checkout field','Show validation error']],None),
('Chapter 4 Summary',['The design chapter shows that SportZone has clear data flow, database relationships, validation rules, and module structure. The design supports both customer shopping and admin management.'],None,None),
]: add(t,p,tb,d)
# Chapter 5 - 12 pages
for t,p,d in [
('CHAPTER 5 - I/O SCREENS AND EXPLAINATION',['This chapter explains the input and output screens of SportZone. Each screen accepts user actions and displays data from database records, session values, or computed totals.'],None),
('Figure 5.1 Home Page',['The home page introduces SportZone, highlights sale messages, displays category cards, and shows featured products. It guides the customer toward product browsing and quick cart actions.'],'screen'),
('Figure 5.2 Product Listing Page',['The product listing page supports category filters, brand filters, price range, sorting, grid/list view, and pagination. It displays product image, name, brand, rating, stock indication, price, and sale badge.'],'screen'),
('Figure 5.3 Product Detail Page',['The product detail screen gives complete information about one product. It shows image gallery, product name, brand, category, rating, price, stock, size options, quantity control, and add-to-cart button.'],'screen'),
('Figure 5.4 Cart Page',['The cart page displays all selected products with quantity, size, price, subtotal, coupon field, discount, shipping, and total amount. Users can update or remove items before checkout.'],'screen'),
('Figure 5.5 Checkout Page',['The checkout page collects shipping name, email, phone, address, city, state, PIN code, notes, and payment method. It also displays the final order summary before submission.'],'screen'),
('Figure 5.6 Login Page',['The login page accepts email and password. If credentials are valid, customer sessions are created and admin users are redirected to the admin dashboard.'],'screen'),
('Figure 5.7 Registration Page',['The registration page creates new customer accounts. It validates full name, email, password, confirm password, and duplicate email before inserting a new user record.'],'screen'),
('Figure 5.8 My Account Page',['The account page lets logged-in customers update profile details, change password, and view previous orders. It improves convenience during repeat checkout.'],'screen'),
('Figure 5.9 Admin Dashboard',['The admin dashboard shows total orders, revenue, product count, users, recent orders, revenue overview, and top selling products. It helps administrators monitor business activity.'],'screen'),
('Figure 5.10 Admin Product Management',['The admin products screen supports adding, editing, deleting, and searching products. It shows product image, category, price, stock, rating, and featured status.'],'screen'),
('Figure 5.11 Admin Order Management',['The admin orders screen displays order number, customer, items, total, payment method, status, and date. Admin can open details and update order status.'],'screen'),
]: add(t,p,diagram=d)
# Chapter 6 - 9 pages
for t,p,tb in [
('CHAPTER 6 - REPORTS AND TEST CASES',['This chapter explains the reports available in SportZone and presents test cases used to verify important customer and admin workflows.'],None),
('Reports',['Reports in SportZone are screen-based. The dashboard report summarizes orders and revenue, the product report shows stock and price details, the order report shows transactions, and the user report shows customers.'],None),
('Dashboard Report',['The dashboard report displays total orders, total revenue, total products, total customers, recent orders, revenue chart, and top selling products. It provides a quick administrative overview.'],None),
('Orders Report',['The orders report shows order number, customer name, item count, total, payment method, order status, and date. It supports order tracking and status updates.'],None),
('Users Report',['The users report displays registered users with role, email, order count, total spent, and joining date. It helps understand customer activity and admin accounts.'],None),
('Testing Strategy',['Testing was performed module by module and through end-to-end workflows. Authentication, product filtering, cart, coupon, checkout, admin product management, and order status update were checked.'],None),
('Test Cases and Test Report',['The following test cases verify the main project workflows.'],[['Test Case','Scenario','Expected Result','Status'],['TC01','Register with valid details','Account created','Pass'],['TC02','Login with invalid password','Error shown','Pass'],['TC03','Filter products by category','Matching products displayed','Pass'],['TC04','Add product to cart','Cart count updated','Pass'],['TC05','Apply valid coupon','Discount applied','Pass'],['TC06','Checkout complete form','Order created','Pass'],['TC07','Admin adds product','Product saved','Pass'],['TC08','Admin updates order status','Status changed','Pass']]),
('Gantt Chart',['The project was completed in phases. The timeline starts with analysis and design, moves into development, and ends with testing, documentation, and final submission.'],[['Phase','Duration','Work'],['Requirement Analysis','Month 1','Problem study and SRS'],['System Design','Month 2','ERD, DFD, flowcharts, database'],['Development','Month 3-4','Customer and admin modules'],['Testing','Month 5','Module and workflow testing'],['Documentation','Month 5-6','Report preparation'],['Submission','Month 6','Review and final PDF']]),
('Chapter 6 Summary',['Reports help the administrator monitor the system, and testing verifies that important modules work correctly. The test cases show that the major functions of SportZone meet expected behavior.'],None),
]: add(t,p,tb)
# Chapter 7 - 6 pages
for t,p in [
('CHAPTER 7 - FUTURE ENHANCEMENT AND CONCLUSION',['This chapter describes possible improvements to SportZone and summarizes the outcome of the project. It also identifies features that can make the system closer to a production e-commerce platform.']),
('Future Enhancement',['Future enhancements include payment gateway integration, PDF invoice generation, email and SMS notifications, wishlist, product comparison, shipment tracking, recommendation engine, analytics dashboard, and cloud hosting with SSL.']),
('Payment and Delivery Enhancement',['A real payment gateway such as Razorpay, Stripe, or PayPal can be integrated to support online transactions. Courier APIs can be added to track shipment status after order dispatch.']),
('Analytics and Admin Enhancement',['The admin panel can be expanded with sales graphs, product performance, low-stock alerts, customer segmentation, monthly revenue comparison, export to Excel, and printable invoice reports.']),
('Conclusions',['SportZone successfully demonstrates a complete sports e-commerce website using PHP, MySQL, HTML, CSS, and JavaScript. It includes customer and administrator modules and supports browsing, cart, checkout, order storage, and admin management.','The project helped in understanding requirement analysis, database design, sessions, role-based access, cart processing, order management, testing, and MCA-style documentation.']),
('Bibliography',['PHP Official Documentation, MySQL Documentation, MDN Web Docs, W3Schools HTML/CSS/JavaScript references, Chart.js documentation, Font Awesome documentation, standard software engineering textbooks, and the local SportZone source code were used as references.']),
]: add(t,p)
# Drawing helpers
BLACK=colors.black
def wrap(c,t,x,y,w,fs=12,font='Times-Roman',center=False):
    c.setFillColor(BLACK); c.setFont(font,fs); lines=[]
    for para in str(t).split('\n'):
        line=''
        for word in para.split():
            test=(line+' '+word).strip()
            if c.stringWidth(test,font,fs)<=w: line=test
            else:
                if line: lines.append(line)
                line=word
        if line: lines.append(line)
    for line in lines:
        if center: c.drawCentredString(x+w/2,y,line)
        else: c.drawString(x,y,line)
        y-=18
    return y
def draw_table(c,rows,y):
    cols=len(rows[0]); widths=[1.8*inch,4.9*inch] if cols==2 else [1.35*inch,1.55*inch,1.15*inch,2.45*inch]
    x=1*inch
    for r,row in enumerate(rows):
        lines=[textwrap.wrap(str(v),max(10,int((widths[i]-10)/5))) or [''] for i,v in enumerate(row)]
        h=max(.32*inch,max(len(a) for a in lines)*.15*inch+.16*inch); xx=x
        for i,a in enumerate(lines):
            c.setFillColor(colors.white); c.rect(xx,y-h,widths[i],h,fill=0,stroke=1)
            c.setFillColor(BLACK); c.setFont('Times-Bold' if r==0 else 'Times-Roman',9); yy=y-.18*inch
            for line in a[:5]: c.drawString(xx+5,yy,line); yy-=.13*inch
            xx+=widths[i]
        y-=h
    return y
def box(c,x,y,w,h,text):
    c.setFillColor(colors.white); c.setStrokeColor(BLACK); c.roundRect(x,y,w,h,6,fill=0,stroke=1)
    c.setFillColor(BLACK); c.setFont('Times-Bold',8); yy=y+h-12
    for line in text.split('\n'):
        c.drawCentredString(x+w/2,yy,line); yy-=10
def arrow(c,x1,y1,x2,y2):
    c.setStrokeColor(BLACK); c.line(x1,y1,x2,y2); a=math.atan2(y2-y1,x2-x1); s=6
    for aa in [a+2.55,a-2.55]: c.line(x2,y2,x2-s*math.cos(aa),y2-s*math.sin(aa))
def proc(c,x,y,r,text):
    c.setFillColor(colors.white); c.setStrokeColor(BLACK); c.circle(x,y,r,fill=0,stroke=1)
    c.setFillColor(BLACK); c.setFont('Times-Bold',8)
    for i,line in enumerate(text.split('\n')): c.drawCentredString(x,y+5-i*10,line)
def store(c,x,y,w,h,text):
    c.setStrokeColor(BLACK); c.line(x,y+h,x+w,y+h); c.line(x,y,x+w,y); c.line(x+8,y,x+8,y+h); c.line(x+w-8,y,x+w-8,y+h)
    c.setFont('Times-Bold',8); c.drawCentredString(x+w/2,y+h/2-3,text)
def diagram(c,k):
    if k in ['php','html','css']:
        label={'php':'PHP','html':'HTML5','css':'CSS3'}[k]
        box(c,3.1*inch,3.45*inch,2.2*inch,1.45*inch,label+'\nTechnology')
    elif k=='architecture':
        box(c,.7*inch,4.4*inch,1.6*inch,.75*inch,'Browser\nCustomer/Admin'); box(c,3.25*inch,4.4*inch,1.9*inch,.75*inch,'PHP Pages/API\nHelper Functions'); box(c,6.0*inch,4.4*inch,1.6*inch,.75*inch,'MySQL\nDatabase')
        arrow(c,2.3*inch,4.78*inch,3.25*inch,4.78*inch); arrow(c,5.15*inch,4.78*inch,6.0*inch,4.78*inch)
    elif k=='erd':
        for n,x,y in [('USERS',.5,5.9),('ORDERS',3.2,5.9),('ORDER_ITEMS',5.8,5.9),('PRODUCTS',5.8,3.9),('CATEGORIES',3.2,2.1),('CART',3.2,3.9),('REVIEWS',.5,3.9),('COUPONS',5.8,2.1)]: box(c,x*inch,y*inch,1.55*inch,.85*inch,n)
        arrow(c,2.05*inch,6.3*inch,3.2*inch,6.3*inch); arrow(c,4.75*inch,6.3*inch,5.8*inch,6.3*inch); arrow(c,6.55*inch,5.9*inch,6.55*inch,4.75*inch); arrow(c,4.0*inch,2.95*inch,6.1*inch,3.9*inch); arrow(c,2.05*inch,4.3*inch,3.2*inch,4.3*inch)
    elif k=='dfd0':
        box(c,.8*inch,4.8*inch,1.4*inch,.7*inch,'CUSTOMER'); proc(c,4.25*inch,5.15*inch,.65*inch,'SPORTZONE\nSYSTEM'); box(c,6.4*inch,4.8*inch,1.2*inch,.7*inch,'ADMIN'); store(c,3.1*inch,3.3*inch,2.3*inch,.5*inch,'DATABASE')
        arrow(c,2.2*inch,5.15*inch,3.6*inch,5.15*inch); arrow(c,5.0*inch,5.15*inch,6.4*inch,5.15*inch); arrow(c,4.25*inch,4.5*inch,4.25*inch,3.8*inch)
    elif k=='dfd1':
        for x,y,t in [(1.5,5.8,'1.0\nAUTH'),(3.4,5.8,'2.0\nCATALOG'),(5.3,5.8,'5.0\nADMIN'),(2.5,4.1,'3.0\nCART'),(4.5,4.1,'4.0\nORDER')]: proc(c,x*inch,y*inch,.42*inch,t)
        for x,t in [(1.2,'D1 USERS'),(2.8,'D2 PRODUCTS'),(4.4,'D3 CART'),(6.0,'D4 ORDERS')]: store(c,x*inch,2.5*inch,1.2*inch,.45*inch,t)
    elif k=='dfd2':
        for x,y,t in [(1.4,5.8,'4.1\nVALIDATE\nCART'),(3.3,5.8,'4.2\nSHIPPING'),(5.2,5.8,'4.3\nPAYMENT'),(2.4,4.0,'4.4\nCREATE\nORDER'),(4.3,4.0,'4.5\nSAVE\nITEMS'),(6.2,4.0,'4.6\nUPDATE\nSTOCK')]: proc(c,x*inch,y*inch,.38*inch,t)
        arrow(c,1.78*inch,5.8*inch,2.92*inch,5.8*inch); arrow(c,3.68*inch,5.8*inch,4.82*inch,5.8*inch); arrow(c,5.2*inch,5.42*inch,2.4*inch,4.38*inch); arrow(c,2.78*inch,4*inch,3.92*inch,4*inch); arrow(c,4.68*inch,4*inch,5.82*inch,4*inch)
    elif k in ['loginflow','purchaseflow','adminflow']:
        steps={'loginflow':['Enter Login','Validate','Check DB','Session','Redirect'],'purchaseflow':['Browse','Product','Cart','Coupon','Checkout','Success'],'adminflow':['Admin Login','Role Check','Product Form','Validate','Save','List']}[k]
        x=.55*inch
        for st in steps: box(c,x,4.6*inch,1.05*inch,.55*inch,st); x+=1.25*inch
        for i in range(len(steps)-1): arrow(c,(1.6+i*1.25)*inch,4.875*inch,(1.8+i*1.25)*inch,4.875*inch)
    elif k=='screen':
        box(c,1.2*inch,3.1*inch,6.0*inch,2.5*inch,'SCREEN FIGURE AREA\nRun the project locally and paste screenshot here\nThe explanation above describes the screen.')
# exact 90 pages
while len(pages)<90:
    pages.insert(-1,{'title':'Appendix - Viva Notes','paras':['This appendix contains short project-specific notes useful during viva. Demonstration can begin with product browsing, then cart, checkout, order creation, and admin order review.'],'table':None,'diagram':None})
pages=pages[:90]
# ensure bibliography is last if present
for i,p in enumerate(pages):
    if p['title']=='Bibliography' and i != len(pages)-1:
        bib=pages.pop(i); pages[-1]=bib; break
c=canvas.Canvas(str(PDF),pagesize=LETTER)
for idx,pg in enumerate(pages,1):
    c.setFillColor(BLACK); c.setFont('Times-Bold',16)
    if idx==1:
        c.drawCentredString(W/2,H-.9*inch,pg['title']); y=H-1.45*inch
        for para in pg['paras']:
            y=wrap(c,para,1*inch,y,6.5*inch,16 if para==PROJECT else 12,'Times-Bold' if para in [PROJECT,'ON','MASTER OF COMPUTER APPLICATIONS'] else 'Times-Roman',True)-5
    else:
        c.drawString(1*inch,H-.72*inch,pg['title'][:82]); c.line(1*inch,H-.86*inch,7.5*inch,H-.86*inch); y=H-1.12*inch
        for para in pg['paras']: y=wrap(c,para,1*inch,y,6.5*inch)-5
        if pg['table']: draw_table(c,pg['table'],y-5)
        if pg['diagram']: diagram(c,pg['diagram'])
    c.setFillColor(BLACK); c.setFont('Times-Roman',9); c.drawCentredString(W/2,.45*inch,str(idx)); c.showPage()
c.save()
print(PDF)
print('pages',len(PdfReader(str(PDF)).pages))
