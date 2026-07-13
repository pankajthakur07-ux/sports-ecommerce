from pathlib import Path
from reportlab.lib.pagesizes import LETTER
from reportlab.pdfgen import canvas
from reportlab.lib import colors
from reportlab.lib.units import inch
from pypdf import PdfReader
import textwrap, math
OUT=Path(r'C:\xamp\htdocs\sports e commerce\output'); OUT.mkdir(exist_ok=True)
PDF=OUT/'SPORTZONE_SPORTS_ECOMMERCE_PROJECT_REPORT_PROMPT_90_PAGES.pdf'
W,H=LETTER; BLACK=colors.black
STUDENT='Prince Thakur'; ROLL='240380010067'; CLS='MCA IV SEM(B)'; BATCH='2024-2026'; GUIDE='Prof. Jawahar Thakur'; PROJECT='SPORTZONE: Sports E-Commerce Website'
def pg(t,kind='text',table=None): return {'t':t,'kind':kind,'table':table}
pages=[]
# Preliminary 10
pages += [pg('Cover Page'),pg('Certificate from Guide'),pg('Certificate from Company'),pg('Student Declaration'),pg('Acknowledgement'),pg('Abstract - Page 1'),pg('Abstract - Page 2'),pg('Table of Contents','toc'),pg('List of Figures','figlist'),pg('List of Tables','tablist')]
# Chapter 1 - 15
pages += [pg(x) for x in ['Chapter 1: Introduction','Company Profile','Introduction to Sports E-Commerce','Objectives','Scope','Existing System','Problems in Existing System','Proposed System','Advantages','Hardware Requirements','Software Requirements','Front-end Technologies','Back-end Technologies','Software Requirement Specification (SRS)','Chapter 1 Summary']]
# Chapter 2 - 20
for t,k in [('Chapter 2: System Design','text'),('System Architecture','arch'),('ER Diagram','erd'),('Context Diagram','context'),('DFD Level-0','dfd0'),('DFD Level-1','dfd1'),('DFD Level-2','dfd2'),('Customer Flowchart','flow'),('Admin Flowchart','adminflow'),('UML Use Case Diagram','usecase'),('Activity Diagram','activity'),('Sequence Diagram','sequence'),('Class Diagram','class'),('Database Relationship Diagram','rel'),('Database Design','text'),('Data Dictionary','dict'),('Decision Table','decisiontable'),('Decision Tree','decisiontree'),('Navigation Structure','nav'),('Module Hierarchy','hierarchy')]: pages.append(pg(t,k))
# Chapter 3 - 10
pages += [pg(x) for x in ['Chapter 3: Database Design','Database Description','SQL Tables Overview','Users and Categories Tables','Products Table','Cart and Coupons Tables','Orders and Order Items Tables','Primary Keys and Foreign Keys','Relationships and Sample Records','SQL Queries Appendix']]
# Chapter 4 - 15
for x in ['Chapter 4: Implementation','Home Page','Login','Registration','Product Page','Product Details','Cart','Checkout','Payment Module','Order Management','Admin Dashboard','Category Management','Inventory Management','User Management','Implementation Summary']:
    pages.append(pg(x,'screen' if x!='Chapter 4: Implementation' and x!='Implementation Summary' else 'text'))
# Chapter 5 - 8
pages += [pg(x) for x in ['Chapter 5: Testing','Test Plan','Unit Testing','Integration Testing','System Testing','Black Box and White Box Testing','Test Cases','Test Result Table']]
# Chapter 6 - 5
for x,k in [('Chapter 6: Project Planning','text'),('Gantt Chart','gantt'),('Project Schedule','text'),('Work Breakdown Structure','wbs'),('Planning Summary','text')]: pages.append(pg(x,k))
# Ch7/8/9/Bib/App condensed to reach 90
pages += [pg(x) for x in ['Chapter 7: Results','Output Analysis','Performance','Advantages of the Project','Chapter 8: Future Enhancements','Future Enhancement Details','Chapter 9: Conclusion','Conclusion Summary','Bibliography and References','Appendix: Source Code, SQL, Screenshots, User Manual']]
priority_remove=['Chapter 1 Summary','Implementation Summary','Planning Summary','Advantages of the Project','Performance','Output Analysis']
for rem in priority_remove:
    if len(pages)<=90: break
    for i,p in enumerate(pages):
        if p['t']==rem:
            pages.pop(i); break
while len(pages)>90:
    pages.pop(-2)
assert len(pages)==90
# content
content={
'Cover Page':['PROJECT REPORT','ON',PROJECT,'SUBMITTED IN PARTIAL FULFILLMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF','MASTER OF COMPUTER APPLICATIONS','Submitted by',STUDENT,f'Roll No: {ROLL}',f'CLASS: {CLS}',f'Batch: {BATCH}','Under the Supervision of',GUIDE,'Department of Computer Science, Himachal Pradesh University, Shimla'],
'Certificate from Guide':[f'It is certified that the project titled "{PROJECT}" has been carried out by {STUDENT}, Roll No. {ROLL}, a bonafide student of MCA final year.','The project work includes analysis, design, coding, testing, documentation, and preparation of a sports e-commerce web application using PHP and MySQL.','The work has been completed under my supervision and is suitable for submission as an MCA final project report.',GUIDE,'Designation: Professor'],
'Certificate from Company':[f'This is to certify that {STUDENT} has completed the project work entitled "{PROJECT}" as a practical web development project.','The project demonstrates customer shopping workflows, administrator product management, database design, and report preparation for a sports retail domain.','Authorized Signatory: ____________________','Date: ____________________'],
'Student Declaration':[f'I {STUDENT}, Roll No. {ROLL}, hereby declare that this project report on "{PROJECT}" is my original work.','The project has been prepared under the guidance of the project supervisor and has not been submitted elsewhere for any other degree or diploma.',STUDENT,f'Class: {CLS}'],
'Acknowledgement':[f'I express sincere gratitude to {GUIDE} for guidance and support during this project.','I also thank the Department of Computer Science, my family, friends, and seniors for their encouragement during analysis, development, testing, and report writing.'],
'Abstract - Page 1':['SportZone is a sports e-commerce website that allows users to browse and purchase sports products such as shoes, jerseys, cricket equipment, basketball items, tennis products, football accessories, and fitness goods.','The system provides customer features including registration, login, product browsing, filtering, product details, cart, coupon application, checkout, and order confirmation.'],
'Abstract - Page 2':['The administrator side provides dashboard statistics, product management, order management, inventory monitoring, category management, and user management.','The system is developed using HTML5, CSS3, JavaScript, Bootstrap-style responsive design, PHP, and MySQL. The report includes diagrams, database design, implementation details, testing, planning, results, future enhancements, and bibliography.']
}
def body(title):
    if title in content: return content[title]
    m={
    'Chapter 1: Introduction':['This chapter introduces the Sports E-Commerce project and explains why an online sports shopping platform is useful for customers and administrators. It covers company profile, objectives, scope, existing system, proposed system, requirements, and SRS.'],
    'Company Profile':['SportZone is considered as a sports retail business that sells products for cricket, football, basketball, tennis, running, and fitness. The online platform supports product display, customer orders, stock management, and administrator control.'],
    'Introduction to Sports E-Commerce':['Sports e-commerce means selling sports-related products through an online system. Customers can view products, compare prices, check stock, select size, add items to cart, apply discounts, and place orders without visiting a physical store.'],
    'Objectives':['The main objectives are to create a customer-friendly sports store, maintain product and order data in MySQL, support cart and checkout, provide admin management, and prepare a secure and maintainable PHP-based project.'],
    'Scope':['The scope includes customer registration, login, catalog browsing, product filtering, cart, checkout, order creation, admin dashboard, product management, order management, inventory management, and reporting.'],
    'Existing System':['In a manual sports store, customers must physically visit or call the seller to check products. Stock, prices, offers, and orders may be maintained in registers or spreadsheets, which increases delay and error.'],
    'Problems in Existing System':['Problems include slow product search, inaccurate stock information, manual billing, weak reporting, limited customer reach, no online order tracking, and difficulty managing discounts or customer order history.'],
    'Proposed System':['The proposed SportZone system centralizes product, cart, order, user, coupon, and review data in a database. Customers use the storefront, while administrators manage products, orders, users, categories, and inventory.'],
    'Advantages':['The project improves product visibility, reduces manual effort, supports quick cart calculation, stores order history, improves admin monitoring, and creates a professional online shopping workflow for sports products.'],
    'Hardware Requirements':['A standard laptop or desktop is enough for development and demonstration. Recommended configuration includes Intel i3 or above, 4 GB RAM, sufficient disk space, keyboard, mouse, and a browser-supported display.'],
    'Software Requirements':['Required software includes Windows operating system, XAMPP, Apache server, PHP, MySQL, phpMyAdmin, web browser, and a code editor such as Visual Studio Code.'],
    'Front-end Technologies':['HTML5 structures pages, CSS3 styles layout and colors, JavaScript adds interaction, and Bootstrap-style components make pages responsive and easier to use on different screens.'],
    'Back-end Technologies':['PHP handles server-side processing, sessions, form handling, cart APIs, order creation, and admin modules. MySQL stores all persistent data such as users, products, cart, orders, reviews, and coupons.'],
    'Software Requirement Specification (SRS)':['The SRS defines functional requirements, non-functional requirements, external interfaces, constraints, user roles, input validation, data storage needs, and expected behavior of the sports e-commerce system.'],
    'Chapter 1 Summary':['Chapter 1 explains the project background, problems in the manual system, proposed solution, tools, requirements, and SRS foundation for the remaining design and implementation chapters.'],
    }
    if title in m: return m[title]
    if 'Chapter 2' in title: return ['This chapter describes the system design of SportZone. It uses architecture diagrams, ER diagram, DFDs, UML diagrams, flowcharts, database relationship diagram, decision table, and decision tree to explain the project structure.']
    if title=='Database Design': return ['Database design defines how information is stored and connected. SportZone separates master data, transaction data, temporary cart data, review data, and coupon rules into related tables.']
    if title=='Data Dictionary': return ['The data dictionary defines each important table and field. It helps developers, examiners, and users understand what each record means and how it is used by the system.']
    if title=='Chapter 3: Database Design': return ['This chapter focuses on the database layer. It explains SQL tables, primary keys, foreign keys, relationships, sample records, and important queries used in SportZone.']
    if 'Table' in title or 'SQL' in title or 'Keys' in title or 'Relationships' in title or 'Database Description' in title: return [f'{title} explains how MySQL supports the sports e-commerce project. The database stores structured records for users, products, categories, carts, orders, order items, coupons, and reviews.']
    if title=='Chapter 4: Implementation': return ['This chapter explains the implemented screens and modules. Each screen includes description, input, and output details so the working of SportZone can be understood clearly.']
    if title=='Implementation Summary': return ['The implementation combines customer pages, administrator pages, API endpoints, shared helper functions, CSS, JavaScript, images, and SQL scripts into one complete sports e-commerce application.']
    if title in ['Chapter 5: Testing','Test Plan','Unit Testing','Integration Testing','System Testing','Black Box and White Box Testing','Test Cases','Test Result Table']: return [f'{title} verifies that the project works correctly. Testing checks registration, login, product browsing, filters, cart, coupon, checkout, order creation, and admin management.']
    if title in ['Chapter 6: Project Planning','Project Schedule','Planning Summary']: return [f'{title} describes how the project work was divided into analysis, design, development, testing, documentation, and final submission stages.']
    if title=='Chapter 7: Results': return ['This chapter explains the output and benefits achieved after implementing SportZone. The result is a working sports e-commerce application with customer and admin workflows.']
    if title=='Output Analysis': return ['Output analysis shows that the system produces product listings, cart totals, order summaries, admin reports, product tables, order details, and user records from database values.']
    if title=='Performance': return ['Performance is suitable for local academic demonstration. Product browsing, cart operations, and order creation work quickly with the current dataset and can be optimized for larger deployments.']
    if title=='Advantages of the Project': return ['Advantages include centralized product data, faster order processing, reduced manual work, better stock visibility, customer convenience, and scope for future online business expansion.']
    if title=='Chapter 8: Future Enhancements': return ['This chapter lists improvements that can make SportZone closer to a commercial e-commerce system, including payment, tracking, personalization, and communication features.']
    if title=='Future Enhancement Details': return ['Future work can include AI product recommendation, online payment gateway, live order tracking, OTP login, wishlist, coupon system improvements, product reviews, email notifications, and mobile app integration.']
    if title=='Chapter 9: Conclusion': return ['SportZone successfully demonstrates a PHP and MySQL based sports e-commerce website. The project covers analysis, design, database, implementation, testing, planning, result evaluation, and future enhancement.']
    if title=='Conclusion Summary': return ['The project helped in understanding web development, database design, session handling, admin role protection, cart processing, order management, testing, and formal MCA documentation.']
    if title=='Bibliography and References': return ['Books: Software Engineering by Pressman and database management references. Websites: PHP manual, MySQL documentation, MDN Web Docs, W3Schools, Bootstrap documentation, Chart.js, and Font Awesome.']
    if title.startswith('Appendix'): return ['Appendix contains source code snippets, SQL queries, screenshots, user manual notes, and diagram references. Important files include includes/db.php, includes/functions.php, api/cart.php, products.php, checkout.php, and admin pages.']
    return [f'{title} provides project-specific information for SportZone. It explains the purpose, input, output, and role of this module in the sports e-commerce workflow.']
# drawing helpers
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
def table(c,rows,y):
    cols=len(rows[0]); widths=[1.9*inch,4.7*inch] if cols==2 else [1.35*inch,1.45*inch,1.25*inch,2.45*inch]
    x=1*inch
    for r,row in enumerate(rows):
        lines=[textwrap.wrap(str(v),max(10,int((widths[i]-10)/5))) or [''] for i,v in enumerate(row)]
        h=max(.33*inch,max(len(a) for a in lines)*.15*inch+.16*inch); xx=x
        for i,a in enumerate(lines):
            c.setFillColor(colors.white); c.rect(xx,y-h,widths[i],h,fill=0,stroke=1)
            c.setFillColor(BLACK); c.setFont('Times-Bold' if r==0 else 'Times-Roman',9); yy=y-.18*inch
            for line in a[:5]: c.drawString(xx+5,yy,line); yy-=.13*inch
            xx+=widths[i]
        y-=h
    return y
def box(c,x,y,w,h,t):
    c.setFillColor(colors.white); c.setStrokeColor(BLACK); c.roundRect(x,y,w,h,6,fill=0,stroke=1)
    c.setFont('Times-Bold',8); c.setFillColor(BLACK); yy=y+h-12
    for line in t.split('\n'): c.drawCentredString(x+w/2,yy,line); yy-=10
def arrow(c,x1,y1,x2,y2):
    c.setStrokeColor(BLACK); c.line(x1,y1,x2,y2); a=math.atan2(y2-y1,x2-x1); s=6
    for aa in [a+2.55,a-2.55]: c.line(x2,y2,x2-s*math.cos(aa),y2-s*math.sin(aa))
def proc(c,x,y,r,t):
    c.setStrokeColor(BLACK); c.circle(x,y,r,fill=0,stroke=1); c.setFont('Times-Bold',8)
    for i,line in enumerate(t.split('\n')): c.drawCentredString(x,y+5-i*10,line)
def store(c,x,y,w,h,t):
    c.setStrokeColor(BLACK); c.line(x,y+h,x+w,y+h); c.line(x,y,x+w,y); c.line(x+8,y,x+8,y+h); c.line(x+w-8,y,x+w-8,y+h); c.setFont('Times-Bold',8); c.drawCentredString(x+w/2,y+h/2-3,t)
def diagram(c,k,title):
    if k in ['arch','nav','hierarchy']:
        labels=['Customer Browser','PHP Pages and APIs','MySQL Database'] if k=='arch' else ['Home','Products','Cart','Checkout','Admin'] if k=='nav' else ['Customer Module','Admin Module','API Module','Database Module']
        x=.7*inch
        for lab in labels: box(c,x,4.5*inch,1.35*inch,.65*inch,lab); x+=1.6*inch
        for i in range(len(labels)-1): arrow(c,(2.05+i*1.6)*inch,4.82*inch,(2.3+i*1.6)*inch,4.82*inch)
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
        for i,t in enumerate(['Browse','Cart','Checkout','Orders','Manage Products','Manage Users']): proc(c,4.1*inch,(6.2-i*.55)*inch,.28*inch,t)
    elif k=='sequence':
        xs=[1.2,2.8,4.4,6.0]; labs=['Customer','PHP','MySQL','Admin']
        for x,l in zip(xs,labs): box(c,x*inch,5.8*inch,1*inch,.45*inch,l); c.line((x+.5)*inch,5.8*inch,(x+.5)*inch,3.3*inch)
        arrow(c,1.7*inch,5.35*inch,3.3*inch,5.35*inch); arrow(c,3.3*inch,5.0*inch,4.9*inch,5.0*inch); arrow(c,4.9*inch,4.65*inch,3.3*inch,4.65*inch); arrow(c,3.3*inch,4.3*inch,1.7*inch,4.3*inch)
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
                c.rect(xx,y-ch,cw if xx>x else 1.4*inch,ch); c.setFont('Times-Bold' if r==0 else 'Times-Roman',8); c.drawCentredString(xx+(cw if xx>x else 1.4*inch)/2,y-.22*inch,cell); xx+=cw if xx>x else 1.4*inch
            y-=ch
    elif k=='wbs':
        box(c,3.1*inch,5.7*inch,2.1*inch,.55*inch,'SportZone Project');
        for i,t in enumerate(['Analysis','Design','Coding','Testing','Report']): box(c,(.7+i*1.45)*inch,4.6*inch,1.2*inch,.55*inch,t); arrow(c,4.15*inch,5.7*inch,(1.3+i*1.45)*inch,5.15*inch)
    elif k=='screen': box(c,1.2*inch,3.1*inch,6*inch,2.5*inch,'SCREENSHOT AREA\nDescription, Input, and Output are explained above.')
# Render
c=canvas.Canvas(str(PDF),pagesize=LETTER)
for i,p in enumerate(pages,1):
    c.setFillColor(BLACK); c.setFont('Times-Bold',16)
    if i==1:
        c.drawCentredString(W/2,H-.9*inch,p['t']); y=H-1.45*inch
        for para in body(p['t']): y=wrap(c,para,1*inch,y,6.5*inch,16 if para==PROJECT else 12,'Times-Bold' if para in [PROJECT,'ON','MASTER OF COMPUTER APPLICATIONS'] else 'Times-Roman',True)-4
    else:
        c.drawString(1*inch,H-.72*inch,p['t'][:82]); c.line(1*inch,H-.86*inch,7.5*inch,H-.86*inch); y=H-1.12*inch
        b=body(p['t'])
        if p['kind']=='screen': b += ['Input: form fields, clicks, search terms, product id, quantity, or admin action depending on screen.','Output: product list, cart total, saved record, order confirmation, table update, or validation message.']
        for para in b: y=wrap(c,para,1*inch,y,6.5*inch)-5
        tab=p.get('table')
        if tab: table(c,tab,y-4)
        if p['kind'] not in ['text','toc','figlist','tablist','dict','decisiontable'] or p['kind'] in ['gantt','wbs']:
            diagram(c,p['kind'],p['t'])
        if p['kind']=='toc': table(c,[['Section','Page'],['Preliminary Pages','i-x'],['Chapter 1: Introduction','1-15'],['Chapter 2: System Design','16-35'],['Chapter 3: Database Design','36-45'],['Chapter 4: Implementation','46-60'],['Chapter 5: Testing','61-68'],['Chapter 6: Planning','69-73'],['Chapter 7-9 and Appendix','74-90']],y-4)
        if p['kind']=='figlist': table(c,[['Figure','Name'],['1','Architecture'],['2','ER Diagram'],['3','Context Diagram'],['4','DFD 0, 1, 2'],['5','Flowcharts'],['6','UML diagrams'],['7','Gantt Chart']],y-4)
        if p['kind']=='tablist': table(c,[['Table','Name'],['1','Requirements'],['2','Database Tables'],['3','Decision Table'],['4','Test Cases'],['5','Gantt Chart']],y-4)
        if p['kind']=='dict': table(c,[['Table','Purpose'],['users','Accounts'],['categories','Sports categories'],['products','Catalog'],['cart','Selected items'],['orders','Order header'],['order_items','Order lines'],['coupons','Discount rules']],y-4)
        if p['kind']=='decisiontable': table(c,[['Condition','Action'],['Valid login','Create session'],['Invalid login','Show error'],['Stock insufficient','Reject cart'],['Coupon valid','Apply discount'],['Missing checkout field','Show validation']],y-4)
    c.setFont('Times-Roman',9); c.drawCentredString(W/2,.45*inch,str(i)); c.showPage()
c.save(); print(PDF); print('pages',len(PdfReader(str(PDF)).pages))

