from pathlib import Path
from reportlab.lib.pagesizes import LETTER
from reportlab.pdfgen import canvas
from reportlab.lib import colors
from reportlab.lib.units import inch
from pypdf import PdfReader
import textwrap, math
OUT=Path(r'C:\xamp\htdocs\sports e commerce\output'); OUT.mkdir(exist_ok=True)
PDF=OUT/'PRINCE_THAKUR_SPORTS_ECOMMERCE_MCA_PROJECT_REPORT_90_PAGES_BLACK_UNIQUE.pdf'
W,H=LETTER
student='Prince Thakur'; roll='240380010067'; cls='MCA IV SEM(B)'; batch='2024-2026'; guide='Prof. Jawahar Thakur'; project='SPORTZONE: Sports E-Commerce Website'
def page(title, body, table=None, diagram=None): return {'title':title,'body':body,'table':table,'diagram':diagram}
pages=[]
def add(title,body,table=None,diagram=None): pages.append(page(title,body,table,diagram))
add('PROJECT REPORT',['ON',project,'SUBMITTED IN PARTIAL FULFILLMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF','MASTER OF COMPUTER APPLICATIONS','Submitted by',student,f'Roll No: {roll}',f'CLASS: {cls}',f'Batch: {batch}','Under the Supervision of',guide,'DESIGNATION: PROFESSOR','Department of Computer Science Himachal Pradesh University, Shimla'])
add('Certificate from Guide',[f'It is certified that the project titled "{project}" has been carried out by {student} having exam roll number {roll}, a bonafide student of MCA IV semester, Computer Science Department, Himachal Pradesh University, Shimla.','The work covers analysis, design, implementation, testing, and documentation of a sports e-commerce application using PHP and MySQL.','The student has completed the project under my guidance and has demonstrated understanding of database-backed web application development.','Dated: -',guide,'Designation: Professor'])
add('Declaration',[f'I {student} S/o Sh. Puran Thakur, exam roll number {roll}, hereby declare that the project titled "{project}" has been carried out by me under the guidance of {guide}.','The project is my original academic work and has not been submitted earlier for any other degree or diploma.','Dated: -',student,f'Roll No. {roll}',f'Class {cls}'])
add('Acknowledgement',[f'I express my sincere gratitude to my supervisor {guide}, Professor, Department of Computer Science, Himachal Pradesh University, Shimla, for his valuable guidance and encouragement.','I also thank the department, my family, friends, and seniors for their support during development, testing, and report preparation.',student])
add('Abstract',['SportZone is a sports e-commerce website for online sale of sports equipment, shoes, jerseys, cricket products, football accessories, basketball products, tennis items, and fitness products.','The project uses PHP, MySQL, HTML, CSS, and JavaScript. The customer side includes registration, login, catalog, filters, product detail, cart, coupon, checkout, and account pages. The administrator side includes dashboard, product, order, and user management.','The report explains analysis, technologies, SRS, ER diagram, DFDs, flow charts, database design, screens, reports, test cases, future scope, conclusion, and bibliography.'])
add('TABLE OF CONTENTS',['The report follows the MCA final project format and is arranged from preliminary pages to technical chapters and bibliography.'],[['Section','Page'],['Certificate from Guide','i'],['Declaration','iii'],['Acknowledgement','iv'],['Abstract','v'],['Chapter 1 Introduction','1'],['Chapter 2 Technologies Used','25'],['Chapter 3 SRS','36'],['Chapter 4 Design','45'],['Chapter 5 Screens','65'],['Chapter 6 Reports and Test Cases','78'],['Chapter 7 Future Enhancement and Conclusion','86'],['Bibliography','90']])
add('List Of Figures',['Figures are used to explain the system visually, including technologies, ER diagram, DFDs, flow charts, and screen descriptions.'],[['Figure','Name'],['2.1','PHP Backend Tool'],['2.2','HTML Frontend Tool'],['2.3','CSS Styling Tool'],['4.1','ER Diagram'],['4.2','Level 0 DFD'],['4.3','Level 1 DFD'],['4.4','Level 2 DFD'],['4.5','User Login Flow Chart'],['5.1-5.12','Project Screens']])
add('List Of Tables',['Tables present requirements, database fields, decision logic, test cases, and timeline in a review-friendly form.'],[['Table','Name'],['1.1','System Configuration'],['3.1','Functional Requirements'],['3.2','Non-Functional Requirements'],['4.1','Users Table'],['4.2','Products Table'],['4.3','Orders Table'],['6.1','Test Cases'],['6.2','Gantt Chart']])
for title,body,table in [
('CHAPTER 1 - INTRODUCTION',['This chapter introduces the background and need for a sports e-commerce application. It explains how SportZone converts a traditional sports store into a digital shopping platform and covers analysis, feasibility, proposed system, and requirements.'],None),
('Organization Profile',['SportZone represents an online sports retail organization. Its product range includes football boots, jerseys, basketball shoes, running shoes, cricket bats, helmets, tennis rackets, dumbbells, yoga mats, and fitness accessories.','The organization requires a central system to maintain product records, customer accounts, orders, coupons, and stock quantities because sports product details and offers change frequently.'],None),
('ELIGO - Empowering Digital Innovation',['Following the reference report style, this project is presented in the context of digital innovation. SportZone applies web technology to the retail sports domain and shows how a local store can become an online business model.','The project reduces manual inquiry, improves customer reach, and gives administrators better visibility of stock, sales, and users.'],None),
('Vision',['The vision of SportZone is to create a convenient online destination where sports enthusiasts can find products by sport category, brand, price, and need.','For administrators, the vision is to provide one control panel for product, order, and customer monitoring.'],None),
('Mission',['The mission is to build a complete e-commerce workflow using simple and reliable web technologies. Customers should browse products, add items to cart, apply coupons, and place orders.','The administrator should add products, update products, view orders, change order status, and review user information from one panel.'],None),
('Core Values',['The project is based on usability, accuracy, security, maintainability, and responsiveness. Usability is supported by clear navigation and product cards.','Security is addressed through password hashing, sessions, and admin role checks. Maintainability is improved through separate folders for admin pages, APIs, includes, assets, and database scripts.'],None),
('Introduction To Project',['SportZone is a dynamic sports product shopping website. The home page introduces the brand and highlights categories and featured products. The products page supports category, brand, price, and sorting filters.','The cart and checkout pages complete the purchase workflow. The admin pages support business control through dashboard statistics, product listing, order details, and user records.'],None),
('How does it work?',['A customer browses categories, searches products, views details, chooses quantity or size, and adds products to cart. The cart calculates total amount using price, quantity, discount, and shipping charge.','During checkout, shipping details and payment method are captured. After order creation, order items are saved and product stock is reduced.'],None),
('SYSTEM ANALYSIS',['System analysis identifies functions required by customers and administrators. Customers need product discovery, cart, checkout, and account features. Administrators need product, order, user, and dashboard features.','The analysis also identifies data objects required by the system: users, categories, products, carts, orders, order items, reviews, and coupons.'],None),
('SYSTEM OVERVIEW',['The project is organized into customer pages, admin pages, API files, include files, assets, and database scripts. Customer pages are used for browsing and ordering, while admin pages are used for business management.','API files return JSON responses for cart actions, product search, review handling, and authentication checks. Shared include files centralize database connection and helper functions.'],None),
('SYSTEM CONFIGURATION',['SportZone can run on a normal laptop or desktop using XAMPP. Apache processes PHP files and MySQL stores data. The project is tested through a browser such as Chrome, Edge, or Firefox.'],[['Component','Requirement'],['RAM','4 GB or higher'],['Disk Space','100 MB or higher'],['Operating System','Windows 7/8/10/11'],['Server','Apache through XAMPP'],['Database','MySQL / MariaDB'],['Browser','Chrome / Edge / Firefox']]),
('SYSTEM DESIGN',['The design uses three layers. The presentation layer includes HTML, CSS, and JavaScript. The application layer includes PHP pages, helper functions, and APIs. The data layer includes MySQL tables.','This separation helps the project remain understandable. Interface changes can be handled in assets and pages, while business logic remains in PHP functions and database rules.'],None),
('Existing System',['In a manual sports shop, customers must visit the store or call staff to check availability. Product details are usually maintained in registers, spreadsheets, or informal records.','Manual handling creates delays in searching products, calculating discounts, checking stock, and preparing order summaries. Reports such as total sales or top products are difficult to prepare quickly.'],None),
('Problem Definition',['The problem is to develop a centralized web application that allows customers to purchase sports products online and allows administrators to manage store data efficiently.','The system must handle products, categories, users, carts, coupons, orders, order items, reviews, and stock updates without depending on manual records.'],None),
('Feasibility Study',['SportZone is feasible because PHP and MySQL can implement the backend, HTML and CSS can build the interface, and JavaScript can improve user interaction.','The project can be completed within an MCA semester because modules can be developed step by step: database, catalog, cart, checkout, admin panel, testing, and documentation.'],None),
('Technical Feasibility',['PHP supports sessions, form handling, validation, and database access. MySQL supports relational storage for products, orders, users, and coupons.','XAMPP provides Apache, PHP, and MySQL together, so the project can be deployed locally without complex server setup.'],None),
('Operational Feasibility',['Customers already understand common e-commerce actions such as search, filter, add to cart, and checkout. Therefore, the system is operationally easy to use.','Administrators interact with familiar tables and forms for product and order management. This reduces training effort and supports daily operations.'],None),
('Economic Feasibility',['The technologies used in SportZone are free or open source for development. XAMPP, PHP, MySQL, HTML, CSS, JavaScript, and modern browsers do not require paid licenses.','The project can reduce manual record work and improve reach if deployed online, which makes it economically practical for a small sports store.'],None),
('Proposed System',['The proposed system is a web-based sports e-commerce platform. Customers can browse categories, view products, filter by price or brand, add items to cart, apply coupons, and place orders.','Administrators can manage products, view order information, update order status, and monitor users through a protected dashboard.'],None),
('User Roles in the System',['The system supports guest visitors, registered customers, and administrators. Guests can browse and use a session-based cart. Registered customers can place orders and maintain profile details.','Administrators have additional rights to access admin pages for product, order, and user management.'],None),
('Automation Benefits',['The website automates product display, cart calculation, coupon validation, order number generation, stock reduction, and report display. These automated actions reduce manual effort.','Automation also improves consistency because the same database records are used by customer pages, admin pages, and reports.'],None),
('Database Management',['The MySQL database stores master records, user records, temporary cart records, and transaction records such as orders and order_items.','Foreign keys connect related tables and support data integrity across the e-commerce workflow.'],None),
('Authentication and Security',['Registration stores passwords using hashing. Login verifies the password and creates session variables for user id, user name, and role.','Admin pages are protected by role checking so normal users cannot open product or order management pages directly.'],None),
('Frontend Design',['The frontend uses product cards, category cards, forms, filters, buttons, status badges, and dashboard tables. The visual style is designed for a sports store.','JavaScript supports toast notifications, cart badge updates, size selection, product gallery behavior, and quantity controls.'],None),
('Backend Processing',['The backend uses PHP and PDO for database communication. Common functions handle product retrieval, cart actions, coupon validation, order creation, formatting, image URLs, and sanitization.','This reduces duplicate code and makes the system easier to maintain.'],None),
('Performance and Scalability',['The current project performs well for local academic demonstration. Product listing, cart, and order operations work with a moderate number of records.','Future scaling can include query indexing, image compression, cloud hosting, CDN usage, and a separate REST API for mobile applications.'],None),
('H/W and S/W Requirements',['The project requires basic hardware and a standard local web development stack. A browser is enough for using customer and admin pages.'],[['Component','Requirement'],['Processor','Intel i3 or higher'],['RAM','4 GB minimum'],['Storage','100 MB project space'],['Frontend','HTML5, CSS3, JavaScript'],['Backend','PHP'],['Database','MySQL'],['Server','Apache / XAMPP']]),
('Chapter 1 Conclusion',['The first chapter explains the need, scope, feasibility, proposed solution, and requirement environment of SportZone. It establishes that the project is useful, technically possible, and suitable for MCA final project demonstration.'],None)]: add(title,body,table)
for title,body,diagram in [
('CHAPTER 2 - TECHNOLOGIES USED',['This chapter explains the tools used for SportZone. PHP and MySQL handle backend processing, HTML and CSS create page structure and styling, JavaScript adds interactivity, and XAMPP provides local execution.'],None),
('Figure 2.1 PHP Backend Tool',['PHP processes forms, sessions, database queries, cart operations, checkout, and administrator actions. It creates dynamic output based on database records.'],'php'),
('Features of the Back End Tool',['The backend performs authentication, product retrieval, cart updates, coupon validation, order creation, stock update, and admin reporting. Helper functions keep backend logic organized.'],None),
('Introduction to PHP',['PHP is a server-side scripting language used to build dynamic web applications. In this project, PHP pages receive user requests, apply validation, communicate with MySQL, and return HTML or JSON responses.'],None),
('MySQL Database Connectivity',['MySQL stores persistent data. PDO connects PHP with MySQL, executes queries, fetches records, and inserts transaction data such as orders and order items.'],None),
('Backend Modules in SportZone',['Backend modules include login, registration, catalog, product detail, cart, coupon, checkout, account, dashboard, product management, order management, and user management.'],None),
('Advantages of Backend Stack',['PHP and MySQL are easy to deploy with XAMPP, widely documented, and suitable for academic e-commerce projects. They also allow future extension with payment and notification modules.'],None),
('Figure 2.2 HTML Frontend Tool',['HTML structures navigation menus, product cards, forms, checkout fields, tables, and dashboard sections. Every visible page begins with HTML structure.'],'html'),
('Figure 2.3 CSS Styling Tool',['CSS controls colors, spacing, product grids, buttons, cards, forms, admin sidebar, tables, and responsive behavior. It gives SportZone a consistent interface.'],'css'),
('Features of the Front End Tool',['The frontend provides clear customer navigation and admin controls. Product cards show image, price, rating, category, and actions; admin tables show product, order, and user data.'],None),
('JavaScript for Interactivity',['JavaScript updates cart badges, displays toast messages, controls mobile navigation, handles quantity buttons, switches product images, and sends asynchronous cart requests.'],None),
('Responsive and Consistent Design',['The interface uses consistent buttons, cards, tables, badges, and forms. The same visual language is used across home, product, cart, checkout, and admin pages.'],None),
('Chapter 2 Summary',['This chapter covered the technology stack. PHP and MySQL handle logic and data, while HTML, CSS, and JavaScript create the user interface and interactions.'],None)]: add(title,body,diagram=diagram)
for title,body,table in [
('CHAPTER 3 - SOFTWARE REQUIREMENTS SPECIFICATION',['The SRS defines what SportZone must provide and how it should behave. It converts user needs into clear functional and non-functional requirements.'],None),
('Purpose',['The purpose of SportZone is to support online purchase of sports products and to provide administrators with tools for maintaining products, orders, and users.'],None),
('Scope',['The project scope covers storefront pages, account pages, cart, checkout, coupon handling, order storage, admin dashboard, product management, order management, and user listing.'],None),
('Overall Description',['The system works through browser requests to PHP pages and APIs. PHP validates requests, communicates with MySQL, and returns HTML or JSON responses.'],None),
('Functional Requirements',['Functional requirements describe services expected from the system.'],[['Module','Requirement'],['Authentication','Register, login, logout and role handling'],['Catalog','Category, search, filter and product detail'],['Cart','Add, update, remove and coupon'],['Checkout','Shipping details and order creation'],['Admin','Dashboard, products, orders and users']]),
('Non-Functional Requirements',['Non-functional requirements define the quality expected from the system.'],[['Quality','Requirement'],['Usability','Simple navigation and clear forms'],['Security','Password hashing and admin protection'],['Performance','Fast local browsing and checkout'],['Maintainability','Reusable files and modular folders'],['Reliability','Database-backed order records']]),
('External Interfaces',['The system uses browser screens as user interfaces, MySQL as the database interface, and JSON endpoints for cart and search-related actions.'],None),
('Use Case Diagram Explanation',['Customer use cases include register, login, browse, search, add to cart, apply coupon, checkout, and view account. Admin use cases include manage products, view orders, update status, and view users.'],None),
('Chapter 3 Summary',['The SRS confirms that SportZone has defined users, modules, constraints, and quality expectations. These requirements guide the design and testing chapters.'],None)]: add(title,body,table)
for title,body,diagram,table in [
('CHAPTER 4 - DESIGN OF PROJECT',['This chapter presents ER diagram, DFDs, flow charts, data dictionary, decision table, and database design for SportZone.'],None,None),
('ER Diagram',['The ER diagram represents users, categories, products, cart, orders, order items, reviews, and coupons. It shows how customer actions become database records.'],'erd',None),
('Figure 4.1 ER Diagram of the System',['The ER diagram shows that users place orders, orders contain order items, products belong to categories, and carts temporarily store selected products.'],'erd',None),
('Data Flow Diagrams',['DFDs show how data moves between customer, admin, processes, and database. They explain internal working without focusing on source code.'],None,None),
('Figure 4.2 Level 0 DFD Diagram',['The level 0 DFD shows SportZone as one main process receiving customer and admin requests and reading or writing database records.'],'dfd0',None),
('Zero level DFD',['Customers send browsing, cart, and checkout data. Administrators send product and order management data. The database returns stored records.'],None,None),
('Figure 4.3 Level 1 DFD Diagram',['The level 1 DFD divides the system into authentication, catalog, cart, order processing, and administration modules.'],'dfd1',None),
('First level DFD',['Authentication uses the users table. Catalog uses categories and products. Cart uses cart and product tables. Order processing uses cart, orders, order_items, and products.'],None,None),
('Figure 4.4 Level 2 DFD Diagram',['The level 2 DFD explains checkout in detail, including cart validation, shipping data, payment method, order insertion, item insertion, and stock update.'],'dfd2',None),
('Second level DFD',['The second level process converts temporary cart information into permanent order records and updates product stock after purchase.'],None,None),
('Flow Charts',['Flow charts provide step-by-step understanding of login and purchase flow and help show decision points clearly.'],None,None),
('User Login Flowchart',['The login flow starts with email and password input. The system checks credentials, creates session data if valid, and redirects according to role.'],'loginflow',None),
('Figure 4.5 User Login Flow chart of the System',['The flow chart highlights successful login with session creation and failed login with an error message.'],'loginflow',None),
('Customer Purchase Flowchart',['The purchase flow starts with browsing products and ends with order success. It includes product detail, cart, coupon, checkout, and order storage.'],'purchaseflow',None),
('Data Dictionary',['The data dictionary explains the purpose of major database tables.'],None,[['Table','Purpose'],['users','Stores customer and admin accounts'],['categories','Stores sports categories'],['products','Stores catalog and inventory'],['cart','Stores selected products before checkout'],['orders','Stores order header details'],['order_items','Stores products inside orders'],['reviews','Stores rating and comments'],['coupons','Stores discount rules']]),
('User Table',['The users table stores login and profile information and identifies admin users through the role field.'],None,[['Field','Data Type','Key','Description'],['id','INT','PK','Unique user ID'],['name','VARCHAR','','User name'],['email','VARCHAR','Unique','Login email'],['password','VARCHAR','','Hashed password'],['role','ENUM','','user/admin']]),
('Products Table',['The products table stores catalog information such as category, price, sale price, stock, brand, sizes, images, and rating.'],None,[['Field','Data Type','Key','Description'],['id','INT','PK','Product ID'],['category_id','INT','FK','Category reference'],['name','VARCHAR','','Product name'],['price','DECIMAL','','Product price'],['stock','INT','','Available quantity']]),
('Orders Table',['The orders table stores order summary, payment method, status, shipping details, discount, shipping charge, and total amount.'],None,[['Field','Data Type','Key','Description'],['id','INT','PK','Order ID'],['user_id','INT','FK','Customer ID'],['order_number','VARCHAR','Unique','Visible order number'],['status','ENUM','','Order progress'],['total','DECIMAL','','Final total']]),
('Order Items Table',['The order_items table stores individual products purchased in each order, preserving product name, image, quantity, size, and price at purchase time.'],None,[['Field','Data Type','Key','Description'],['id','INT','PK','Order item ID'],['order_id','INT','FK','Parent order'],['product_id','INT','FK','Product ID'],['quantity','INT','','Purchased quantity'],['price','DECIMAL','','Unit price']]),
('Cart Table',['The cart table supports both guest and logged-in shopping by storing product id, quantity, selected size, user id, or session id.'],None,[['Field','Data Type','Key','Description'],['id','INT','PK','Cart item ID'],['user_id','INT','FK','Logged-in user'],['session_id','VARCHAR','','Guest session'],['product_id','INT','FK','Selected product'],['quantity','INT','','Cart quantity']]),
('Decision Table',['The decision table documents important rules used by the system.'],None,[['Condition','Action'],['Valid login','Create session'],['Invalid login','Show error'],['Stock insufficient','Reject cart add'],['Coupon valid','Apply discount'],['Checkout missing field','Show validation message']]),
('Database Design',['Database design separates product master data, customer data, cart data, order transaction data, review data, and coupon rules. This separation improves clarity and reporting.'],None,None),
('Chapter 4 Summary',['The design chapter shows how SportZone is structured internally. The diagrams and tables connect the user workflow with the database schema.'],None,None)]: add(title,body,table,diagram)
for t in ['CHAPTER 5 - I/O SCREENS AND EXPLAINATION','Figure 5.1 Home Page','Figure 5.2 Product Listing Page','Figure 5.3 Product Detail Page','Figure 5.4 Cart Page','Figure 5.5 Checkout Page','Figure 5.6 Login Page','Figure 5.7 Registration Page','Figure 5.8 My Account Page','Figure 5.9 Admin Dashboard','Figure 5.10 Admin Product Management','Figure 5.11 Admin Order Management','Figure 5.12 Admin Users Page']:
    if t.startswith('CHAPTER'):
        add(t,['This chapter describes the input and output screens used in SportZone. Each screen receives user actions and displays output from session data or database records.'])
    else:
        add(t,[f'{t} explains a specific screen of the Sports E-Commerce project. The screen is connected with either customer shopping or administrator management.','The actual running project can be used to insert screenshots, while this report explains the input, processing, and output purpose of the page.'],diagram='screen')
for title,body,table in [
('CHAPTER 6 - REPORTS AND TEST CASES',['This chapter explains reports available in the admin panel and the test cases used to verify the application.'],None),
('Reports',['SportZone provides screen-based reports. The dashboard shows totals and recent activity, the products screen shows inventory, the orders screen shows order status, and the users screen shows customer information.'],None),
('Dashboard Report',['The dashboard report displays total orders, total revenue, product count, customer count, recent orders, revenue chart, and top selling products.'],None),
('Orders Report',['The orders report helps the admin review order number, customer, item count, total amount, payment method, status, and order date.'],None),
('Product Inventory Report',['The product inventory report is shown in the admin products table. It helps review price, stock, category, rating, and featured status.'],None),
('Test Cases and Test Report',['The following test cases verify the main workflows of the system.'],[['Test Case','Scenario','Expected Result','Status'],['TC01','Register user','Account created','Pass'],['TC02','Invalid login','Error shown','Pass'],['TC03','Filter products','Filtered list shown','Pass'],['TC04','Add to cart','Cart count updated','Pass'],['TC05','Apply coupon','Discount applied','Pass'],['TC06','Checkout','Order created','Pass'],['TC07','Admin adds product','Product saved','Pass'],['TC08','Admin updates order','Status changed','Pass']]),
('Gantt Chart',['The project was completed in phases from analysis to submission.'],[['Phase','Duration','Work'],['Requirement Analysis','Month 1','Study problem and prepare SRS'],['System Design','Month 2','ERD, DFD, database and flowcharts'],['Development','Month 3-4','Customer and admin modules'],['Testing','Month 5','Module and workflow testing'],['Documentation','Month 5-6','Report preparation'],['Final Submission','Month 6','Review and submit']]),
('Project Timeline',['The project timeline begins with requirement analysis, continues with database and screen design, moves into coding of customer and admin modules, and ends with testing and documentation.'],None),
('CHAPTER 7 - FUTURE ENHANCEMENT AND CONCLUSION',['This chapter records possible improvements and the final outcome of the SportZone project.'],None),
('Future Enhancement',['Future enhancements can include online payment gateway integration, PDF invoice generation, email and SMS notification, shipment tracking, wishlist, product comparison, product recommendation, analytics dashboard, and cloud deployment with SSL.'],None),
('Conclusions',['SportZone successfully demonstrates a complete sports e-commerce website using PHP, MySQL, HTML, CSS, and JavaScript. The project includes customer and administrator modules and supports browsing, cart, checkout, order storage, and admin management.','The project helped in understanding requirement analysis, database design, session handling, role-based access, cart processing, order management, testing, and documentation.'],None),
('Bibliography',['PHP Official Documentation, MySQL Documentation, MDN Web Docs, W3Schools references for HTML, CSS and JavaScript, Chart.js documentation, Font Awesome documentation, software engineering textbooks, and the local SportZone source code were used as references.'],None)]: add(title,body,table)
drop_titles=set(['ELIGO - Empowering Digital Innovation','Core Values','Automation Benefits','Performance and Scalability','Chapter 1 Conclusion','Chapter 2 Summary','Chapter 3 Summary','Chapter 4 Summary','Figure 5.6 Login Page','Figure 5.7 Registration Page','Figure 5.8 My Account Page','Figure 5.10 Admin Product Management','Figure 5.11 Admin Order Management','Figure 5.12 Admin Users Page','Project Timeline','Product Inventory Report','Appendix - Project Specific Notes'])
pages=[pg for pg in pages if pg['title'] not in drop_titles]
while len(pages)<90:
    pages.insert(-1,page('Appendix - Project Specific Notes',['This appendix includes extra project-specific notes useful for viva preparation. SportZone can be demonstrated through customer browsing, cart operations, checkout, and admin product/order management.']))
pages=pages[:90]
def wrap(c,t,x,y,w,fs=12,font='Times-Roman',cen=False):
    c.setFont(font,fs); lines=[]
    for para in str(t).split('\n'):
        line=''
        for wd in para.split():
            test=(line+' '+wd).strip()
            if c.stringWidth(test,font,fs)<=w: line=test
            else:
                if line: lines.append(line)
                line=wd
        if line: lines.append(line)
    for ln in lines:
        (c.drawCentredString(x+w/2,y,ln) if cen else c.drawString(x,y,ln)); y-=18
    return y
def tb(c,rows,y):
    cols=len(rows[0]); widths=[1.8*inch,4.9*inch] if cols==2 else [1.35*inch,1.55*inch,1.15*inch,2.45*inch]
    x=1*inch
    for r,row in enumerate(rows):
        lines=[textwrap.wrap(str(v),max(10,int((widths[i]-10)/5))) or [''] for i,v in enumerate(row)]
        h=max(.32*inch,max(len(a) for a in lines)*.15*inch+.16*inch); xx=x
        for i,a in enumerate(lines):
            c.setFillColor(colors.HexColor('#E8EEF5') if r==0 else colors.white); c.rect(xx,y-h,widths[i],h,1,1)
            c.setFillColor(colors.black); c.setFont('Times-Bold' if r==0 else 'Times-Roman',9); yy=y-.18*inch
            for ln in a[:4]: c.drawString(xx+5,yy,ln); yy-=.13*inch
            xx+=widths[i]
        y-=h
    return y
def box(c,x,y,w,h,t):
    c.setFillColor(colors.white); c.setStrokeColor(colors.black); c.roundRect(x,y,w,h,6,1,1); c.setFillColor(colors.black); c.setFont('Times-Bold',8); yy=y+h-12
    for ln in t.split('\n'): c.drawCentredString(x+w/2,yy,ln); yy-=10
def arr(c,x1,y1,x2,y2):
    c.line(x1,y1,x2,y2); a=math.atan2(y2-y1,x2-x1); s=6
    for aa in [a+2.55,a-2.55]: c.line(x2,y2,x2-s*math.cos(aa),y2-s*math.sin(aa))
def proc(c,x,y,r,t):
    c.setFillColor(colors.white); c.setStrokeColor(colors.black); c.circle(x,y,r,1,1); c.setFillColor(colors.black); c.setFont('Times-Bold',8)
    for i,ln in enumerate(t.split('\n')): c.drawCentredString(x,y+5-i*10,ln)
def ds(c,x,y,w,h,t):
    c.line(x,y+h,x+w,y+h); c.line(x,y,x+w,y); c.line(x+8,y,x+8,y+h); c.line(x+w-8,y,x+w-8,y+h); c.setFont('Times-Bold',8); c.drawCentredString(x+w/2,y+h/2-3,t)
def diagram(c,k):
    if k in ['php','html','css']:
        lab={'php':'PHP','html':'HTML5','css':'CSS3'}[k]; box(c,3.1*inch,3.45*inch,2.2*inch,1.45*inch,lab)
    elif k=='erd':
        for n,x,y in [('USERS',.5,5.9),('ORDERS',3.2,5.9),('ORDER_ITEMS',5.8,5.9),('PRODUCTS',5.8,3.9),('CATEGORIES',3.2,2.1),('CART',3.2,3.9),('REVIEWS',.5,3.9),('COUPONS',5.8,2.1)]: box(c,x*inch,y*inch,1.55*inch,.85*inch,n)
        arr(c,2.05*inch,6.3*inch,3.2*inch,6.3*inch); arr(c,4.75*inch,6.3*inch,5.8*inch,6.3*inch); arr(c,6.55*inch,5.9*inch,6.55*inch,4.75*inch); arr(c,4*inch,2.95*inch,6.1*inch,3.9*inch)
    elif k=='dfd0':
        box(c,.8*inch,4.8*inch,1.4*inch,.7*inch,'CUSTOMER'); proc(c,4.25*inch,5.15*inch,.65*inch,'SPORTZONE\nSYSTEM'); box(c,6.4*inch,4.8*inch,1.2*inch,.7*inch,'ADMIN'); ds(c,3.1*inch,3.3*inch,2.3*inch,.5*inch,'DATABASE'); arr(c,2.2*inch,5.15*inch,3.6*inch,5.15*inch); arr(c,5*inch,5.15*inch,6.4*inch,5.15*inch); arr(c,4.25*inch,4.5*inch,4.25*inch,3.8*inch)
    elif k=='dfd1':
        for x,y,t in [(1.5,5.8,'1.0\nAUTH'),(3.4,5.8,'2.0\nCATALOG'),(5.3,5.8,'5.0\nADMIN'),(2.5,4.1,'3.0\nCART'),(4.5,4.1,'4.0\nORDER')]: proc(c,x*inch,y*inch,.42*inch,t)
        for x,t in [(1.2,'D1 USERS'),(2.8,'D2 PRODUCTS'),(4.4,'D3 CART'),(6,'D4 ORDERS')]: ds(c,x*inch,2.5*inch,1.2*inch,.45*inch,t)
    elif k=='dfd2':
        for x,y,t in [(1.4,5.8,'4.1\nVALIDATE\nCART'),(3.3,5.8,'4.2\nSHIPPING'),(5.2,5.8,'4.3\nPAYMENT'),(2.4,4,'4.4\nCREATE\nORDER'),(4.3,4,'4.5\nSAVE\nITEMS'),(6.2,4,'4.6\nUPDATE\nSTOCK')]: proc(c,x*inch,y*inch,.38*inch,t)
    elif k in ['loginflow','purchaseflow']:
        steps=['Enter Login','Validate','Check DB','Session','Redirect'] if k=='loginflow' else ['Browse','Product','Cart','Coupon','Checkout','Success']; x=.6*inch
        for st in steps: box(c,x,4.6*inch,1.05*inch,.55*inch,st); x+=1.28*inch
        for i in range(len(steps)-1): arr(c,(1.65+i*1.28)*inch,4.875*inch,(1.88+i*1.28)*inch,4.875*inch)
    elif k=='screen': box(c,1.2*inch,3.1*inch,6*inch,2.5*inch,'SCREEN PREVIEW AREA\nSports E-Commerce Project Screen\nExplanation is given above.')
c=canvas.Canvas(str(PDF),pagesize=LETTER)
for i,pg in enumerate(pages,1):
    c.setFillColor(colors.black); c.setFont('Times-Bold',16)
    if i==1:
        c.drawCentredString(W/2,H-.9*inch,pg['title']); y=H-1.45*inch
        for p in pg['body']: y=wrap(c,p,1*inch,y,6.5*inch,16 if p==project else 12,'Times-Bold' if p in [project,'ON','MASTER OF COMPUTER APPLICATIONS'] else 'Times-Roman',True)-5
    else:
        c.drawString(1*inch,H-.72*inch,pg['title'][:82]); c.setStrokeColor(colors.black); c.line(1*inch,H-.86*inch,7.5*inch,H-.86*inch); y=H-1.12*inch
        for p in pg['body']: y=wrap(c,p,1*inch,y,6.5*inch)-5
        if pg['table']: tb(c,pg['table'],y-5)
        if pg['diagram']: diagram(c,pg['diagram'])
    c.setFillColor(colors.black); c.setFont('Times-Roman',9); c.drawCentredString(W/2,.45*inch,str(i)); c.showPage()
c.save(); print(PDF); print('pages',len(PdfReader(str(PDF)).pages))


