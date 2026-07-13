from pathlib import Path
from reportlab.lib.pagesizes import LETTER
from reportlab.pdfgen import canvas
from reportlab.lib import colors
from reportlab.lib.units import inch
from pypdf import PdfReader
import textwrap, math
OUT=Path(r'C:\xamp\htdocs\sports e commerce\output'); OUT.mkdir(exist_ok=True)
PDF=OUT/'SPORTZONE_FULL_DETAILED_PROJECT_REPORT_90_PAGES_BLACK_TEXT.pdf'
W,H=LETTER; BLACK=colors.black
PROJECT='SPORTZONE: Sports E-Commerce Website'; STUDENT='Prince Thakur'; ROLL='240380010067'; CLASS='MCA IV SEM(B)'; BATCH='2024-2026'; GUIDE='Prof. Jawahar Thakur'
def pg(t,kind='text',table=None): return {'title':t,'kind':kind,'table':table}
pages=[]
# Preliminary pages 10
pages += [pg('Cover Page'),pg('Certificate from Guide'),pg('Certificate from Company / Organization'),pg('Student Declaration'),pg('Acknowledgement'),pg('Abstract - Page 1'),pg('Abstract - Page 2'),pg('Table of Contents','toc'),pg('List of Figures','figlist'),pg('List of Tables','tablist')]
# Chapter 1 16 pages
pages += [pg(t) for t in ['Chapter 1: Introduction','Company Profile','Introduction to Sports E-Commerce','Objectives of the Project','Scope of the Project','Existing System','Problems in Existing System','Proposed System','Advantages of Proposed System','Hardware Requirements','Software Requirements','Front-end Technologies','Back-end Technologies','Software Requirement Specification Overview','User Roles and Access Control','Chapter 1 Summary']]
# Chapter 2 20 pages
for t,k in [('Chapter 2: System Design','text'),('System Architecture','arch'),('ER Diagram','erd'),('Context Diagram','context'),('DFD Level-0','dfd0'),('DFD Level-1','dfd1'),('DFD Level-2','dfd2'),('Customer Purchase Flowchart','flow'),('Admin Management Flowchart','adminflow'),('UML Use Case Diagram','usecase'),('Activity Diagram','activity'),('Sequence Diagram','sequence'),('Class Diagram','class'),('Database Relationship Diagram','rel'),('Database Design','text'),('Data Dictionary','dict'),('Decision Table','decisiontable'),('Decision Tree','decisiontree'),('Navigation Structure','nav'),('Module Hierarchy','hierarchy')]: pages.append(pg(t,k))
# Chapter 3 10 pages
pages += [pg(t) for t in ['Chapter 3: Database Design','Database Description','Users and Categories SQL Tables','Products SQL Table','Cart and Coupons SQL Tables','Orders and Order Items SQL Tables','Primary Keys','Foreign Keys','Relationships and Sample Records','Important SQL Queries']]
# Chapter 4 13 pages (screens include description/input/output)
for t in ['Chapter 4: Implementation','Home Page','Login Screen','Registration Screen','Product Page','Product Details Page','Cart Page','Checkout Page','Payment Module','Order Management','Admin Dashboard','Inventory and Category Management','User Management']:
    pages.append(pg(t,'screen' if t!='Chapter 4: Implementation' else 'text'))
# Chapter 5 8 pages
pages += [pg(t) for t in ['Chapter 5: Testing','Test Plan','Unit Testing','Integration Testing','System Testing','Black Box Testing','White Box Testing','Test Cases and Result Table']]
# Chapter 6 5 pages
for t,k in [('Chapter 6: Project Planning','text'),('Gantt Chart','gantt'),('Project Schedule','text'),('Work Breakdown Structure','wbs'),('Planning Summary','text')]: pages.append(pg(t,k))
# Remaining 8 pages
pages += [pg(t) for t in ['Chapter 7: Results','Output Analysis','Performance and Advantages','Chapter 8: Future Enhancements','Future Enhancement Details','Chapter 9: Conclusion','Bibliography','Appendix: Source Code, SQL Queries, Screenshots, User Manual']]
assert len(pages)==90
# content helpers
def prelim(title):
    data={
    'Cover Page':['PROJECT REPORT','ON',PROJECT,'SUBMITTED IN PARTIAL FULFILLMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF','MASTER OF COMPUTER APPLICATIONS','Submitted by',STUDENT,f'Roll No: {ROLL}',f'CLASS: {CLASS}',f'Batch: {BATCH}','Under the Supervision of',GUIDE,'Department of Computer Science, Himachal Pradesh University, Shimla'],
    'Certificate from Guide':[f'It is certified that the project titled "{PROJECT}" has been carried out by {STUDENT}, Roll No. {ROLL}, a bonafide student of MCA final year, Department of Computer Science, Himachal Pradesh University, Shimla.','The project is a record of work accomplished as partial fulfillment for the award of Master of Computer Applications. The work includes analysis of an existing sports retail process, design of an e-commerce solution, database design, module implementation, testing, and documentation.','The student has worked on customer modules, administrator modules, cart operations, checkout, order management, product management, and database-backed reporting. I wish him success in his career.','Dated: -',GUIDE,'Designation: Professor'],
    'Certificate from Company / Organization':[f'This is to certify that {STUDENT} has completed the project work entitled "{PROJECT}" as a practical web application project in the sports retail domain.','The project demonstrates a complete online shopping workflow and includes product catalog, user account, cart, order, admin dashboard, category, inventory, and database modules. The application shows how a manual sports store can be represented through a structured web-based system.','Authorized Signatory: ____________________','Organization / Workplace: ____________________','Date: ____________________'],
    'Student Declaration':[f'I {STUDENT}, Roll No. {ROLL}, hereby declare that the project titled "{PROJECT}" has been carried out by me under the guidance of {GUIDE}.','The work presented in this report is original and has not been submitted for the award of any other degree or diploma. The tools and references used during the project have been acknowledged in the bibliography and appendix sections.','The project files, database design, diagrams, testing details, and report content are prepared for academic evaluation as an MCA final project.',STUDENT,f'Class: {CLASS}'],
    'Acknowledgement':[f'I express sincere gratitude to {GUIDE}, Professor, Department of Computer Science, Himachal Pradesh University, Shimla, for his valuable guidance during this project.','I thank the faculty members and staff of the department for providing academic support and technical learning opportunities. I also thank my family, friends, and seniors for motivation during requirement analysis, development, testing, and documentation.','Their cooperation helped me complete the report, understand the project structure, and prepare the system for final presentation.',STUDENT],
    'Abstract - Page 1':['SportZone is a web-based sports e-commerce application created to support online shopping for sports and fitness products. The system contains product categories such as cricket, football, basketball, running, tennis, and fitness. Customers can browse products, view details, select quantity or size, add items to cart, apply coupons, and place orders.','The application solves common problems of manual sports retail stores, such as slow product inquiry, inaccurate stock visibility, manual billing, and limited customer reach. By using a database-driven website, product and order information becomes easier to manage and retrieve.','The customer module focuses on ease of shopping. The administrator module focuses on product, category, inventory, order, and user management.'],
    'Abstract - Page 2':['The project is implemented using HTML5, CSS3, JavaScript, Bootstrap-style responsive design, PHP, and MySQL. PHP handles server-side processing, session management, API responses, validation, and database interaction. MySQL stores users, products, categories, cart items, orders, order items, coupons, and reviews.','This report includes preliminary pages, introduction, system design, database design, implementation, testing, project planning, results, future enhancements, conclusion, bibliography, and appendix. It also includes professionally drawn diagrams such as system architecture, ER diagram, context diagram, DFDs, flowcharts, UML diagrams, class diagram, relationship diagram, Gantt chart, navigation structure, and module hierarchy.']}
    return data.get(title,[])
def content(title):
    if title in [p['title'] for p in pages[:10]]: return prelim(title)
    m={
'Chapter 1: Introduction':['This chapter introduces the Sports E-Commerce project and explains the need for an online shopping system in the sports retail domain. It studies the background of a sports product store, current manual limitations, proposed automated solution, project objectives, scope, and technical requirements.','SportZone is designed as a complete academic e-commerce project. It gives customers a convenient shopping interface and gives administrators a controlled dashboard for product, order, user, category, and inventory management.'],
'Company Profile':['SportZone represents a sports retail organization that deals in cricket bats, football boots, basketball shoes, running shoes, jerseys, tennis rackets, dumbbells, yoga mats, helmets, and other fitness products. The business requires a platform where product information can be updated quickly and displayed attractively.','A sports store usually serves students, athletes, coaches, gym users, and casual sports enthusiasts. These users need clear information about product size, brand, price, stock, discount, and category. SportZone uses a database-driven catalog to organize this information.','The company profile in this report is based on a realistic sports retail scenario where customer service, stock control, and order tracking are important for smooth operation.'],
'Introduction to Sports E-Commerce':['Sports e-commerce is the process of selling sports equipment and fitness products through an online platform. Customers can browse product categories, compare prices, check stock, choose product size, and place orders from any browser.','In the SportZone project, e-commerce activities are represented through product listing, product detail, cart, coupon, checkout, and order confirmation modules. The system also supports administrator tasks such as adding products, updating inventory, and viewing order status.','The sports domain is suitable for e-commerce because product variety is large and customers often compare features before purchasing. A digital catalog reduces effort for both buyer and seller.'],
'Objectives of the Project':['The first objective is to create an online sports product store with a clean user interface. The second objective is to store all products, categories, users, orders, cart items, reviews, and coupons in MySQL.','Another objective is to implement customer workflows such as registration, login, browsing, filtering, cart, checkout, and order history. The admin objective is to provide dashboard, product management, order management, inventory control, and user management.','The project also aims to demonstrate formal software engineering practices through SRS, ERD, DFD, UML, testing, Gantt chart, and documentation.'],
'Scope of the Project':['The scope includes the complete customer side and administrator side of a sports e-commerce website. Customers can view products, filter them by category or brand, add selected products to cart, apply coupons, and place orders.','Administrators can manage product details, prices, stock, categories, users, and order status. The database supports master data, transaction data, and support data.','The current project is designed for local XAMPP deployment. Real payment gateway, courier API, and production security hardening are listed as future enhancements.'],
'Existing System':['In an existing manual sports store, product details are maintained in paper registers, spreadsheets, or simple billing systems. Customers need to call or visit the store to ask about availability, price, and size.','Manual systems make it difficult to search products quickly, apply consistent discounts, maintain stock, track orders, and prepare reports. Staff members must manually calculate totals and check inventory.','The existing system also limits business reach because customers outside the local area cannot view the catalog easily.'],
'Problems in Existing System':['Major problems include inaccurate stock information, slow product searching, manual discount calculation, no real-time order tracking, limited business visibility, and difficulty preparing sales summaries.','Manual records can be lost, duplicated, or updated incorrectly. Customers may receive wrong availability information, and administrators may find it difficult to identify low-stock products.','The lack of a centralized database affects decision making because the owner cannot quickly know total orders, revenue, top products, or customer activity.'],
'Proposed System':['The proposed SportZone system is a web-based e-commerce application using PHP and MySQL. It centralizes product catalog, cart, customer, order, coupon, review, and inventory information.','Customers use the storefront to browse, search, filter, add to cart, and checkout. Administrators use the admin panel to manage products, categories, orders, inventory, and users.','The proposed system reduces manual work and improves product visibility, data accuracy, customer convenience, and administrator control.'],
'Advantages of Proposed System':['The proposed system provides 24-hour product visibility, quick product filtering, organized cart calculation, coupon support, order storage, and admin dashboard reports.','It reduces paperwork and improves accuracy by storing information in related database tables. Product data can be updated once and reflected across product listing, product details, cart, and admin pages.','The system also creates a foundation for future features such as online payment, live tracking, email notification, wishlist, and mobile application integration.'],
'Hardware Requirements':['The project does not require expensive hardware. A standard computer can run Apache, PHP, MySQL, and a browser for development and demonstration.','Recommended hardware includes Intel i3 or higher processor, 4 GB RAM minimum, 100 MB or more free storage for project files and database, keyboard, mouse, and display.','For production deployment, stronger server hardware or cloud hosting can be selected according to expected traffic, database size, and media storage needs.'],
'Software Requirements':['Software requirements include Windows operating system, XAMPP server package, Apache web server, PHP, MySQL or MariaDB, phpMyAdmin, a browser, and a code editor.','The project folder is placed in htdocs. The database SQL file is imported through phpMyAdmin. The application runs through localhost and communicates with MySQL using PHP PDO connection.','Browser tools can be used to inspect layout, network requests, JavaScript errors, and responsive behavior during testing.'],
'Front-end Technologies':['HTML5 is used to create the structure of pages such as home, products, product details, cart, checkout, login, registration, account, and admin pages. CSS3 controls layout, colors, spacing, cards, forms, tables, badges, and responsiveness.','JavaScript improves interaction by updating cart badge, controlling quantity buttons, showing toast messages, switching product images, and sending asynchronous cart requests. Bootstrap-style responsive principles help the website work on different screen sizes.','Together, these front-end tools create the customer-facing and admin-facing interface of SportZone.'],
'Back-end Technologies':['PHP is used for server-side processing. It validates forms, manages sessions, handles login, creates orders, updates product stock, and returns JSON from API endpoints.','MySQL stores persistent records. Tables are created for users, categories, products, cart, orders, order_items, reviews, and coupons. PDO is used for secure and structured database access.','Back-end processing is organized through common include files and helper functions, making the code easier to understand and maintain.'],
'Software Requirement Specification (SRS)':['The SRS defines the expected behavior of SportZone. Functional requirements include registration, login, product browsing, search, filter, cart, coupon, checkout, order creation, product management, order management, and user listing.','Non-functional requirements include usability, reliability, maintainability, security, responsiveness, and data integrity. The system should be simple to use, store accurate records, and protect administrator pages through role checking.','The SRS becomes the base for system design, implementation, and testing.']}
    if title in m: return m[title]
    if title.startswith('Chapter 2'): return ['This chapter explains system design. It converts requirements into diagrams and technical structures such as architecture, ERD, DFD, flowcharts, UML diagrams, database design, decision table, decision tree, navigation structure, and module hierarchy.','The purpose of system design is to show how customer actions, admin operations, PHP processing, and MySQL storage work together inside SportZone.']
    if title.startswith('Chapter 3'): return ['This chapter describes the database layer of SportZone in detail. It explains tables, keys, relationships, sample records, and SQL queries used to support customer and admin modules.','The database design is important because the whole e-commerce workflow depends on accurate users, products, cart, orders, order_items, coupons, and reviews data.']
    if title.startswith('Chapter 4'): return ['This chapter describes implementation screens. Each screen explanation includes its purpose, input, output, and role in the Sports E-Commerce system.','The implementation combines customer-facing pages, administrator pages, API files, shared helper functions, CSS, JavaScript, product images, category images, and SQL scripts.']
    if title.startswith('Chapter 5'): return ['This chapter explains the testing process used for SportZone. Testing checks whether all modules work according to requirements and whether invalid input is handled properly.','Testing covers registration, login, product browsing, product filtering, cart operations, coupon application, checkout, order creation, product management, and order status update.']
    if title.startswith('Chapter 6'): return ['This chapter explains project planning. It describes how the work is divided into requirement analysis, design, coding, testing, documentation, and final submission.','Planning helps keep the project organized and ensures that diagrams, database design, implementation, testing, and report writing are completed in sequence.']
    generic={
'System Architecture':['The system architecture shows the connection between browser, PHP application layer, API layer, helper functions, and MySQL database. Customer and admin users interact with the browser interface. PHP receives requests and sends database queries.','This diagram is necessary because it gives a high-level view of the complete project before studying detailed database and data flow diagrams.'],
'ER Diagram':['The ER diagram defines the entities and relationships of SportZone. The main entities are users, categories, products, cart, orders, order_items, reviews, and coupons.','Users can place many orders, orders contain many order items, products belong to categories, and carts temporarily store selected products before checkout.'],
'Context Diagram':['The context diagram shows SportZone as one complete system. Customers send browsing, cart, and checkout requests. Administrators send management requests. The database provides product, user, cart, and order data.'],
'DFD Level-0':['DFD Level-0 represents the overall data movement of SportZone. It shows customer input, admin input, system process, and database storage at a broad level.'],
'DFD Level-1':['DFD Level-1 breaks the system into major processes: authentication, product catalog, cart management, order processing, and administration. Each process reads or writes relevant data stores.'],
'DFD Level-2':['DFD Level-2 focuses on checkout and order processing. It includes cart validation, shipping information, payment selection, order creation, order item insertion, stock update, and cart clearing.'],
'Customer Flowchart':['The customer flowchart shows how a customer moves from home page to product listing, product detail, cart, coupon, checkout, and order success. It helps understand the shopping path.'],
'Admin Flowchart':['The admin flowchart explains how an administrator logs in, verifies role, opens the dashboard, manages products, updates orders, and views users.'],
'UML Use Case Diagram':['The use case diagram identifies interactions between customer, admin, and system functions. Customer use cases include browse, cart, checkout, and account. Admin use cases include product, order, inventory, category, and user management.'],
'Activity Diagram':['The activity diagram shows the sequence of activities in the purchase workflow. It begins with browsing, continues through cart and checkout, and ends with order creation.'],
'Sequence Diagram':['The sequence diagram shows time-based interaction among customer, browser, PHP application, and MySQL database during an order process. It explains request and response order.'],
'Class Diagram':['The class diagram presents conceptual classes such as User, Product, Cart, Order, OrderItem, Coupon, Review, Category, and Admin. It helps understand object-level responsibilities.'],
'Database Relationship Diagram':['The relationship diagram focuses on table connections. It shows how primary keys and foreign keys connect users, products, categories, cart, orders, and order_items.'],
'Database Design':['Database design defines the storage structure for SportZone. It separates master data, temporary data, transaction data, and supporting data to avoid confusion and duplication.'],
'Data Dictionary':['The data dictionary explains important fields and their meanings. It helps developers and examiners understand how each table contributes to the project workflow.'],
'Decision Table':['The decision table describes rules used in login, cart, coupon, checkout, and admin order update. It maps conditions to system actions.'],
'Decision Tree':['The decision tree shows branching choices. For example, valid login creates a session, invalid login shows error, valid coupon applies discount, and invalid coupon displays a message.'],
'Navigation Structure':['Navigation structure explains how users move between home, products, product details, cart, checkout, account, and admin pages. A clear navigation structure improves usability.'],
'Module Hierarchy':['Module hierarchy groups the system into customer module, admin module, API module, database module, and asset module. This helps explain project organization.']}
    if title in generic: return generic[title]
    if 'Table' in title or 'Keys' in title or 'Relationships' in title or 'Queries' in title or 'Records' in title or 'Database Description' in title: return [f'{title} explains a specific part of SportZone database design. The MySQL database supports product display, customer cart, checkout, order history, admin reports, and stock management.', 'The table structure uses primary keys for unique records and foreign keys for relationships. This keeps the application data consistent and easier to query.']
    if title in ['Home Page','Login Screen','Registration Screen','Product Page','Product Details Page','Cart Page','Checkout Page','Payment Module','Order Management','Admin Dashboard','Category Management','Inventory Management','User Management']:
        return [f'{title} is an implementation screen of SportZone. It supports a specific customer or administrator task and connects interface actions with backend processing.', 'Description: The screen displays relevant data and provides controls for the user. Input: text fields, buttons, filters, IDs, quantities, or admin form values. Output: updated page, validation message, cart total, saved record, order confirmation, or table result.']
    if title in ['Test Plan','Unit Testing','Integration Testing','System Testing','Black Box Testing','White Box Testing','Test Cases','Test Result Table']:
        return [f'{title} explains how SportZone is verified. Testing ensures that customer features, admin features, database operations, and validation rules work correctly.', 'Expected testing outcomes include successful registration, correct login behavior, accurate product filtering, correct cart totals, valid order creation, and proper admin updates.']
    if title=='Gantt Chart': return ['The Gantt chart displays the project timeline month-wise. It shows requirement analysis, design, development, testing, documentation, and submission stages.']
    if title=='Work Breakdown Structure': return ['The work breakdown structure divides the project into smaller work units: analysis, design, frontend development, backend development, database creation, testing, report writing, and final review.']
    if title in ['Project Schedule','Planning Summary']: return [f'{title} describes how development tasks were arranged so that project activities could be completed in a systematic order.']
    if title=='Chapter 7: Results': return ['The result of the project is a working sports e-commerce application that supports customer shopping and administrator management. The output screens show product records, cart totals, order summaries, and admin tables.']
    if title=='Output Analysis': return ['Output analysis confirms that each module produces meaningful results. Product pages show catalog data, cart pages show calculated totals, checkout creates orders, and admin pages show reports and management tables.']
    if title=='Performance': return ['Performance is suitable for local demonstration. Product retrieval, cart update, coupon validation, and order creation work quickly with the seeded project database.']
    if title=='Advantages of the Project': return ['The project improves customer convenience, product visibility, order accuracy, and administrator control. It also reduces paper records and makes the system ready for future online features.']
    if title=='Chapter 8: Future Enhancements': return ['This chapter lists future features that can make SportZone more advanced, secure, and commercially useful.']
    if title=='Future Enhancement Details': return ['Future enhancements include AI product recommendation, online payment gateway, live order tracking, OTP login, wishlist, improved coupon system, product reviews, email notifications, and mobile app integration.']
    if title=='Chapter 9: Conclusion': return ['SportZone successfully demonstrates a sports e-commerce website using PHP and MySQL. It covers customer shopping, admin management, database design, diagrams, testing, planning, and documentation.']
    if title=='Conclusion Summary': return ['The project helped in understanding real web application development concepts such as sessions, forms, CRUD operations, APIs, relational database design, role control, testing, and report preparation.']
    if title=='Bibliography and References': return ['Books: Software Engineering by Roger Pressman, Database Management System textbooks, and web development references. Websites: PHP manual, MySQL documentation, MDN Web Docs, W3Schools, Bootstrap documentation, Chart.js, and Font Awesome.']
    if title.startswith('Appendix'): return ['Appendix includes source code snippets, SQL queries, screenshots, user manual, and diagram references. Important files include includes/db.php, includes/functions.php, api/cart.php, products.php, checkout.php, admin/products.php, and database/sports_ecommerce.sql.']
    return [f'{title} provides detailed project information for SportZone and explains its role in the overall sports e-commerce workflow.']
# Drawing helpers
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
        y-=17
    return y
def draw_table(c,rows,y):
    cols=len(rows[0]); widths=[1.8*inch,4.9*inch] if cols==2 else [1.35*inch,1.45*inch,1.2*inch,2.5*inch]
    x=1*inch
    for r,row in enumerate(rows):
        lines=[textwrap.wrap(str(v),max(10,int((widths[i]-10)/5))) or [''] for i,v in enumerate(row)]
        h=max(.31*inch,max(len(a) for a in lines)*.14*inch+.15*inch); xx=x
        for i,a in enumerate(lines):
            c.setFillColor(colors.white); c.rect(xx,y-h,widths[i],h,fill=0,stroke=1)
            c.setFillColor(BLACK); c.setFont('Times-Bold' if r==0 else 'Times-Roman',8.5); yy=y-.17*inch
            for line in a[:5]: c.drawString(xx+5,yy,line); yy-=.12*inch
            xx+=widths[i]
        y-=h
    return y
def box(c,x,y,w,h,t):
    c.setStrokeColor(BLACK); c.setFillColor(colors.white); c.roundRect(x,y,w,h,6,fill=0,stroke=1)
    c.setFillColor(BLACK); c.setFont('Times-Bold',8); yy=y+h-12
    for line in t.split('\n'): c.drawCentredString(x+w/2,yy,line); yy-=10
def arrow(c,x1,y1,x2,y2):
    c.setStrokeColor(BLACK); c.line(x1,y1,x2,y2); a=math.atan2(y2-y1,x2-x1); s=6
    for aa in [a+2.55,a-2.55]: c.line(x2,y2,x2-s*math.cos(aa),y2-s*math.sin(aa))
def proc(c,x,y,r,t):
    c.setStrokeColor(BLACK); c.circle(x,y,r,fill=0,stroke=1); c.setFont('Times-Bold',8)
    for i,line in enumerate(t.split('\n')): c.drawCentredString(x,y+5-i*10,line)
def store(c,x,y,w,h,t):
    c.setStrokeColor(BLACK); c.line(x,y+h,x+w,y+h); c.line(x,y,x+w,y); c.line(x+8,y,x+8,y+h); c.line(x+w-8,y,x+w-8,y+h); c.setFont('Times-Bold',8); c.drawCentredString(x+w/2,y+h/2-3,t)
def diagram(c,k):
    if k in ['arch','nav','hierarchy']:
        labels=['Customer Browser','PHP Pages / APIs','MySQL Database'] if k=='arch' else ['Home','Products','Cart','Checkout','Admin'] if k=='nav' else ['Customer Module','Admin Module','API Module','Database Module']
        x=.7*inch
        for lab in labels: box(c,x,4.55*inch,1.35*inch,.65*inch,lab); x+=1.6*inch
        for i in range(len(labels)-1): arrow(c,(2.05+i*1.6)*inch,4.88*inch,(2.3+i*1.6)*inch,4.88*inch)
    elif k in ['erd','rel']:
        for n,x,y in [('USERS',.5,5.9),('ORDERS',3.2,5.9),('ORDER_ITEMS',5.8,5.9),('PRODUCTS',5.8,3.9),('CATEGORIES',3.2,2.1),('CART',3.2,3.9),('REVIEWS',.5,3.9),('COUPONS',5.8,2.1)]: box(c,x*inch,y*inch,1.55*inch,.85*inch,n)
        arrow(c,2.05*inch,6.3*inch,3.2*inch,6.3*inch); arrow(c,4.75*inch,6.3*inch,5.8*inch,6.3*inch); arrow(c,6.55*inch,5.9*inch,6.55*inch,4.75*inch); arrow(c,4*inch,2.95*inch,6.1*inch,3.9*inch); arrow(c,2.05*inch,4.3*inch,3.2*inch,4.3*inch)
    elif k in ['context','dfd0']:
        box(c,.8*inch,4.8*inch,1.4*inch,.7*inch,'CUSTOMER'); proc(c,4.25*inch,5.15*inch,.65*inch,'SPORTZONE\nSYSTEM'); box(c,6.4*inch,4.8*inch,1.2*inch,.7*inch,'ADMIN'); store(c,3.1*inch,3.3*inch,2.3*inch,.5*inch,'DATABASE')
        arrow(c,2.2*inch,5.15*inch,3.6*inch,5.15*inch); arrow(c,5*inch,5.15*inch,6.4*inch,5.15*inch); arrow(c,4.25*inch,4.5*inch,4.25*inch,3.8*inch)
    elif k=='dfd1':
        for x,y,t in [(1.5,5.8,'1.0\nAUTH'),(3.4,5.8,'2.0\nCATALOG'),(5.3,5.8,'5.0\nADMIN'),(2.5,4.1,'3.0\nCART'),(4.5,4.1,'4.0\nORDER')]: proc(c,x*inch,y*inch,.42*inch,t)
        for x,t in [(1.2,'D1 USERS'),(2.8,'D2 PRODUCTS'),(4.4,'D3 CART'),(6,'D4 ORDERS')]: store(c,x*inch,2.5*inch,1.2*inch,.45*inch,t)
    elif k=='dfd2':
        for x,y,t in [(1.4,5.8,'4.1\nVALIDATE'),(3.3,5.8,'4.2\nSHIPPING'),(5.2,5.8,'4.3\nPAYMENT'),(2.4,4,'4.4\nORDER'),(4.3,4,'4.5\nITEMS'),(6.2,4,'4.6\nSTOCK')]: proc(c,x*inch,y*inch,.38*inch,t)
    elif k in ['flow','adminflow','activity']:
        steps=['Browse','Product','Cart','Checkout','Order'] if k!='adminflow' else ['Login','Verify','Product Form','Save','List']
        x=.8*inch
        for s in steps: box(c,x,4.7*inch,1.05*inch,.55*inch,s); x+=1.35*inch
        for i in range(len(steps)-1): arrow(c,(1.85+i*1.35)*inch,4.98*inch,(2.15+i*1.35)*inch,4.98*inch)
    elif k=='usecase':
        box(c,.8*inch,5.2*inch,1.2*inch,.55*inch,'Customer'); box(c,6.4*inch,5.2*inch,1.2*inch,.55*inch,'Admin')
        for i,t in enumerate(['Browse','Cart','Checkout','Orders','Products','Users']): proc(c,4.1*inch,(6.2-i*.55)*inch,.28*inch,t)
    elif k=='sequence':
        xs=[1.2,2.8,4.4,6.0]; labs=['Customer','Browser/PHP','MySQL','Admin']
        for x,l in zip(xs,labs): box(c,x*inch,5.8*inch,1.05*inch,.45*inch,l); c.line((x+.52)*inch,5.8*inch,(x+.52)*inch,3.3*inch)
        arrow(c,1.72*inch,5.35*inch,3.32*inch,5.35*inch); arrow(c,3.32*inch,5.0*inch,4.92*inch,5.0*inch); arrow(c,4.92*inch,4.65*inch,3.32*inch,4.65*inch); arrow(c,3.32*inch,4.3*inch,1.72*inch,4.3*inch)
    elif k=='class':
        for n,x,y in [('User',.8,5.5),('Product',2.6,5.5),('Cart',4.4,5.5),('Order',6.0,5.5),('Admin',2.6,3.9),('Coupon',4.4,3.9)]: box(c,x*inch,y*inch,1.2*inch,.7*inch,n+'\nfields\nmethods')
    elif k=='decisiontree':
        box(c,3.2*inch,5.6*inch,1.4*inch,.55*inch,'User Action'); box(c,1.3*inch,4.6*inch,1.5*inch,.55*inch,'Valid'); box(c,5.0*inch,4.6*inch,1.5*inch,.55*inch,'Invalid'); arrow(c,3.9*inch,5.6*inch,2.05*inch,5.15*inch); arrow(c,3.9*inch,5.6*inch,5.75*inch,5.15*inch); box(c,1.3*inch,3.7*inch,1.5*inch,.55*inch,'Process'); box(c,5.0*inch,3.7*inch,1.5*inch,.55*inch,'Show Error')
    elif k=='gantt':
        rows=[['Task','M1','M2','M3','M4','M5','M6'],['Analysis','X','','','','',''],['Design','','X','','','',''],['Coding','','','X','X','',''],['Testing','','','','','X',''],['Report','','','','','X','X']]
        y=5.9*inch; x=1*inch; cw=.8*inch; ch=.32*inch
        for r,row in enumerate(rows):
            xx=x
            for cell in row:
                width=cw if xx>x else 1.4*inch; c.rect(xx,y-ch,width,ch); c.setFont('Times-Bold' if r==0 else 'Times-Roman',8); c.drawCentredString(xx+width/2,y-.22*inch,cell); xx+=width
            y-=ch
    elif k=='wbs':
        box(c,3.1*inch,5.7*inch,2.1*inch,.55*inch,'SportZone Project')
        for i,t in enumerate(['Analysis','Design','Coding','Testing','Report']): box(c,(.7+i*1.45)*inch,4.6*inch,1.2*inch,.55*inch,t); arrow(c,4.15*inch,5.7*inch,(1.3+i*1.45)*inch,5.15*inch)
    elif k=='screen': box(c,1.2*inch,3.1*inch,6*inch,2.5*inch,'SCREENSHOT AREA\nDescription, Input, and Output are explained on this page.')
# Render PDF
c=canvas.Canvas(str(PDF),pagesize=LETTER)
for i,p in enumerate(pages,1):
    c.setFillColor(BLACK); c.setFont('Times-Bold',16)
    if i==1:
        c.drawCentredString(W/2,H-.9*inch,p['title']); y=H-1.45*inch
        for para in content(p['title']): y=wrap(c,para,1*inch,y,6.5*inch,16 if para==PROJECT else 12,'Times-Bold' if para in [PROJECT,'ON','MASTER OF COMPUTER APPLICATIONS'] else 'Times-Roman',True)-4
    else:
        c.drawString(1*inch,H-.72*inch,p['title'][:82]); c.line(1*inch,H-.86*inch,7.5*inch,H-.86*inch); y=H-1.08*inch
        text=content(p['title'])
        if p['kind']=='screen': text += ['Input: Customer or admin enters data using fields, buttons, filters, quantity controls, search boxes, or form values depending on the screen.','Output: The page displays product data, validation result, cart total, saved record, order confirmation, dashboard table, or status message.']
        for para in text: y=wrap(c,para,1*inch,y,6.5*inch)-4
        if p['table']: draw_table(c,p['table'],y-4)
        if p['kind']=='toc': draw_table(c,[['Section','Pages'],['Preliminary Pages','i-x'],['Chapter 1: Introduction','1-16'],['Chapter 2: System Design','17-36'],['Chapter 3: Database Design','37-46'],['Chapter 4: Implementation','47-59'],['Chapter 5: Testing','60-67'],['Chapter 6: Project Planning','68-72'],['Chapter 7-9, Bibliography, Appendix','73-90']],y-4)
        if p['kind']=='figlist': draw_table(c,[['Figure','Name'],['1','System Architecture'],['2','ER Diagram'],['3','Context and DFDs'],['4','Flowcharts'],['5','UML Diagrams'],['6','Gantt Chart'],['7','Navigation and Module Hierarchy']],y-4)
        if p['kind']=='tablist': draw_table(c,[['Table','Name'],['1','Hardware and Software Requirements'],['2','SRS Requirements'],['3','Database Tables'],['4','Decision Table'],['5','Test Cases'],['6','Gantt Chart']],y-4)
        if p['kind']=='dict': draw_table(c,[['Table','Purpose'],['users','Customer and admin accounts'],['categories','Product categories'],['products','Catalog and stock'],['cart','Temporary selection'],['orders','Order header'],['order_items','Order product lines'],['coupons','Discount rules']],y-4)
        if p['kind']=='decisiontable': draw_table(c,[['Condition','Action'],['Valid login','Create session'],['Invalid login','Show error'],['Stock not enough','Reject cart'],['Coupon valid','Apply discount'],['Missing checkout data','Show validation message']],y-4)
        if p['kind'] not in ['text','toc','figlist','tablist','dict','decisiontable']: diagram(c,p['kind'])
    c.setFont('Times-Roman',9); c.drawCentredString(W/2,.45*inch,str(i)); c.showPage()
c.save(); print(PDF); print('pages',len(PdfReader(str(PDF)).pages))
