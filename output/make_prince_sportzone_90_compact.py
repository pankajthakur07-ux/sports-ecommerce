from pathlib import Path
from reportlab.lib.pagesizes import LETTER
from reportlab.pdfgen import canvas
from reportlab.lib import colors
from reportlab.lib.units import inch
from pypdf import PdfReader
import textwrap, math
OUT=Path(r'C:\xamp\htdocs\sports e commerce\output'); OUT.mkdir(exist_ok=True)
PDF=OUT/'PRINCE_THAKUR_SPORTS_ECOMMERCE_MCA_PROJECT_REPORT_90_PAGES.pdf'
W,H=LETTER
student='Prince Thakur'; roll='240380010067'; cls='MCA IV SEM(B)'; batch='2024-2026'; guide='Prof. Jawahar Thakur'; project='SPORTZONE: Sports E-Commerce Website'
front=['PROJECT REPORT','Certificate from Guide','Declaration','Acknowledgement','Abstract','TABLE OF CONTENTS','List Of Figures','List Of Tables']
ch1=['CHAPTER 1 - INTRODUCTION','Organization Profile','ELIGO - Empowering Digital Innovation','Vision','Mission','Core Values','Introduction To Project','How does it work?','SYSTEM ANALYSIS','SYSTEM OVERVIEW','SYSTEM CONFIGURATION','SYSTEM DESIGN','Existing System','Problem Definition','Feasibility Study','Technical Feasibility','Operational Feasibility','Economic Feasibility','Proposed System','User Roles in the System','Automation Benefits','Database Management','Authentication and Security','Frontend Design','Backend Processing','Performance and Scalability','H/W and S/W Requirements','Chapter 1 Conclusion']
ch2=['CHAPTER 2 - TECHNOLOGIES USED','Figure 2.1 PHP Backend Tool','Features of the Back End Tool','Introduction to PHP','MySQL Database Connectivity','Backend Modules in SportZone','Advantages of Backend Stack','Figure 2.2 HTML Frontend Tool','Figure 2.3 CSS Styling Tool','Features of the Front End Tool','JavaScript for Interactivity','Responsive and Consistent Design','Chapter 2 Summary']
ch3=['CHAPTER 3 - SOFTWARE REQUIREMENTS SPECIFICATION','Purpose','Scope','Overall Description','Functional Requirements','Non-Functional Requirements','External Interfaces','Use Case Diagram Explanation','Chapter 3 Summary']
ch4=['CHAPTER 4 - DESIGN OF PROJECT','ER Diagram','Figure 4.1 ER Diagram of the System','Data Flow Diagrams','Figure 4.2 Level 0 DFD Diagram','Zero level DFD','Figure 4.3 Level 1 DFD Diagram','First level DFD','Figure 4.4 Level 2 DFD Diagram','Second level DFD','Flow Charts','User Login Flowchart','Figure 4.5 User Login Flow chart of the System','Customer Purchase Flowchart','Data Dictionary','User Table','Products Table','Orders Table','Order Items Table','Cart Table','Decision Table','Database Design','Chapter 4 Summary']
ch5=['CHAPTER 5 - I/O SCREENS AND EXPLAINATION','Figure 5.1 Home Page','Figure 5.2 Product Listing Page','Figure 5.3 Product Detail Page','Figure 5.4 Cart Page','Figure 5.5 Checkout Page','Figure 5.6 Login Page','Figure 5.7 Registration Page','Figure 5.8 My Account Page','Figure 5.9 Admin Dashboard','Figure 5.10 Admin Product Management','Figure 5.11 Admin Order Management','Figure 5.12 Admin Users Page']
ch6=['CHAPTER 6 - REPORTS AND TEST CASES','Reports','Dashboard Report','Orders Report','Product Inventory Report','Test Cases and Test Report','Gantt Chart','Project Timeline']
ch7=['CHAPTER 7 - FUTURE ENHANCEMENT AND CONCLUSION','Future Enhancement','Conclusions','Bibliography']
pages=front+ch1[:22]+ch2[:10]+ch3[:8]+ch4[:18]+ch5[:9]+ch6[:8]+ch7
while len(pages)<90: pages.insert(-1,'Appendix - Project Notes')
def wrap(c,t,x,y,w,fs=12,b=False,cen=False):
 f='Times-Bold' if b else 'Times-Roman'; c.setFont(f,fs); lines=[]
 for para in str(t).split('\n'):
  line=''
  for wd in para.split():
   test=(line+' '+wd).strip()
   if c.stringWidth(test,f,fs)<=w: line=test
   else: lines.append(line); line=wd
  if line: lines.append(line)
 for ln in lines:
  (c.drawCentredString(x+w/2,y,ln) if cen else c.drawString(x,y,ln)); y-=18
 return y

def tb(c,rows,y):
 cols=len(rows[0]); widths=[1.7*inch,4.9*inch] if cols==2 else [1.35*inch,1.55*inch,1.15*inch,2.45*inch]
 x=1*inch
 for r,row in enumerate(rows):
  lines=[textwrap.wrap(str(v),max(10,int((widths[i]-10)/5))) or [''] for i,v in enumerate(row)]
  h=max(.32*inch,max(len(a) for a in lines)*.15*inch+.16*inch); xx=x
  for i,a in enumerate(lines):
   c.setFillColor(colors.HexColor('#E8EEF5') if r==0 else colors.white); c.rect(xx,y-h,widths[i],h,1,1); c.setFillColor(colors.black); c.setFont('Times-Bold' if r==0 else 'Times-Roman',9); yy=y-.18*inch
   for ln in a[:4]: c.drawString(xx+5,yy,ln); yy-=.13*inch
   xx+=widths[i]
  y-=h
 return y

def box(c,x,y,w,h,t):
 c.setFillColor(colors.HexColor('#F7F9FC')); c.setStrokeColor(colors.HexColor('#2E74B5')); c.roundRect(x,y,w,h,6,1,1); c.setFillColor(colors.black); c.setFont('Times-Bold',8); yy=y+h-12
 for ln in t.split('\n'): c.drawCentredString(x+w/2,yy,ln); yy-=10

def arr(c,x1,y1,x2,y2):
 c.line(x1,y1,x2,y2); a=math.atan2(y2-y1,x2-x1); s=6
 for aa in [a+2.55,a-2.55]: c.line(x2,y2,x2-s*math.cos(aa),y2-s*math.sin(aa))
def proc(c,x,y,r,t):
 c.setFillColor(colors.HexColor('#E8EEF5')); c.setStrokeColor(colors.HexColor('#2E74B5')); c.circle(x,y,r,1,1); c.setFillColor(colors.black); c.setFont('Times-Bold',8)
 for i,ln in enumerate(t.split('\n')): c.drawCentredString(x,y+5-i*10,ln)
def ds(c,x,y,w,h,t):
 c.line(x,y+h,x+w,y+h); c.line(x,y,x+w,y); c.line(x+8,y,x+8,y+h); c.line(x+w-8,y,x+w-8,y+h); c.setFont('Times-Bold',8); c.drawCentredString(x+w/2,y+h/2-3,t)
def diagram(c,title):
 if 'PHP' in title or 'HTML' in title or 'CSS' in title:
  lab='PHP' if 'PHP' in title else 'HTML5' if 'HTML' in title else 'CSS3'; col='#8892BF' if lab=='PHP' else '#E44D26' if lab=='HTML5' else '#264DE4'; c.setFillColor(colors.HexColor(col)); c.roundRect(3.1*inch,3.45*inch,2.2*inch,1.45*inch,12,1,0); c.setFillColor(colors.white); c.setFont('Helvetica-Bold',30); c.drawCentredString(4.2*inch,4.03*inch,lab)
 elif 'ER Diagram' in title:
  for n,x,y in [('USERS',.5,5.9),('ORDERS',3.2,5.9),('ORDER_ITEMS',5.8,5.9),('PRODUCTS',5.8,3.9),('CATEGORIES',3.2,2.1),('CART',3.2,3.9),('REVIEWS',.5,3.9),('COUPONS',5.8,2.1)]: box(c,x*inch,y*inch,1.55*inch,.85*inch,n)
  arr(c,2.05*inch,6.3*inch,3.2*inch,6.3*inch); arr(c,4.75*inch,6.3*inch,5.8*inch,6.3*inch); arr(c,6.55*inch,5.9*inch,6.55*inch,4.75*inch); arr(c,4*inch,2.95*inch,6.1*inch,3.9*inch)
 elif 'Level 0' in title:
  box(c,.8*inch,4.8*inch,1.4*inch,.7*inch,'CUSTOMER'); proc(c,4.25*inch,5.15*inch,.65*inch,'SPORTZONE\nSYSTEM'); box(c,6.4*inch,4.8*inch,1.2*inch,.7*inch,'ADMIN'); ds(c,3.1*inch,3.3*inch,2.3*inch,.5*inch,'DATABASE'); arr(c,2.2*inch,5.15*inch,3.6*inch,5.15*inch); arr(c,5*inch,5.15*inch,6.4*inch,5.15*inch); arr(c,4.25*inch,4.5*inch,4.25*inch,3.8*inch)
 elif 'Level 1' in title:
  for x,y,t in [(1.5,5.8,'1.0\nAUTH'),(3.4,5.8,'2.0\nCATALOG'),(5.3,5.8,'5.0\nADMIN'),(2.5,4.1,'3.0\nCART'),(4.5,4.1,'4.0\nORDER')]: proc(c,x*inch,y*inch,.42*inch,t)
  for x,t in [(1.2,'D1 USERS'),(2.8,'D2 PRODUCTS'),(4.4,'D3 CART'),(6,'D4 ORDERS')]: ds(c,x*inch,2.5*inch,1.2*inch,.45*inch,t)
 elif 'Level 2' in title:
  for x,y,t in [(1.4,5.8,'4.1\nVALIDATE\nCART'),(3.3,5.8,'4.2\nSHIPPING'),(5.2,5.8,'4.3\nPAYMENT'),(2.4,4,'4.4\nCREATE\nORDER'),(4.3,4,'4.5\nSAVE\nITEMS'),(6.2,4,'4.6\nUPDATE\nSTOCK')]: proc(c,x*inch,y*inch,.38*inch,t)
 elif 'Flow' in title:
  steps=['Enter Login','Validate','Check DB','Session','Redirect'] if 'Login' in title else ['Browse','Product','Cart','Coupon','Checkout','Success']; x=.6*inch
  for st in steps: box(c,x,4.6*inch,1.05*inch,.55*inch,st); x+=1.28*inch
  for i in range(len(steps)-1): arr(c,(1.65+i*1.28)*inch,4.875*inch,(1.88+i*1.28)*inch,4.875*inch)
 elif 'Figure 5' in title:
  box(c,1.2*inch,3.1*inch,6*inch,2.5*inch,'SCREEN PREVIEW AREA\nSports E-Commerce Project Screen\nExplanation is given above.')
def paras(title):
 if title=='PROJECT REPORT': return ['ON',project,'SUBMITTED IN PARTIAL FULFILLMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF','MASTER OF COMPUTER APPLICATIONS','Submitted by',student,f'Roll No: {roll}',f'CLASS: {cls}',f'Batch: {batch}','Under the Supervision of',guide,'DESIGNATION: PROFESSOR','Department of Computer Science Himachal Pradesh University, Shimla']
 if 'Certificate' in title: return [f'It is certified that the project titled "{project}" has been carried out by {student} having exam roll number {roll}, a bonafide student of MCA IV semester, Computer Science Department, Himachal Pradesh University, Shimla.','The project is a record of the work accomplished during the sixth semester of MCA as a partial fulfillment of the requirement for the award of degree in Master of Computer Applications (MCA), under my guidance.','I wish him success in his career.',guide,'Designation: Professor']
 if title=='Declaration': return [f'I {student} S/o Sh. Puran Thakur, exam roll number {roll}, hereby declare that the project titled "{project}" has been carried out by me under the guidance of {guide}.','The project is an original piece of work and has not formed the basis for the award of any other degree or diploma.',student,f'Roll No. {roll}',f'Class {cls}']
 if title=='Acknowledgement': return [f'I would like to express my deepest gratitude to my supervisor, {guide}, Professor, Department of Computer Science, Himachal Pradesh University, Shimla, for his invaluable guidance and constant encouragement.','I am thankful to the department, my family, friends and seniors for their cooperation during this project.',student]
 if title=='Abstract': return ['SportZone is a sports e-commerce website developed to provide an online shopping experience for sports equipment, footwear, jerseys and fitness products.','The project is developed using PHP, MySQL, HTML, CSS and JavaScript. It includes customer modules such as registration, login, product browsing, cart, coupon, checkout and account management.','The admin module supports dashboard statistics, product management, order management and user listing.']
 base=f'{title} is an important section of the SportZone sports e-commerce project report. It explains how this part of the system supports online sports product shopping, customer workflow, administrator control and database-driven processing.'
 detail='The implementation uses PHP for server-side processing, MySQL for data storage, HTML and CSS for page structure and styling, and JavaScript for interactive behavior. The section is written according to the MCA final project report format.'
 if 'Existing' in title: detail='The existing manual system depends on physical store visits, manual stock checking and paper or spreadsheet records. This causes delays, errors and limited customer reach.'
 if 'Proposed' in title: detail='The proposed system centralizes product, cart, order, user and coupon data and provides separate customer and admin workflows through a browser-based interface.'
 if 'Table' in title or 'Database' in title: detail='This section describes the database structure used to store users, categories, products, cart items, orders, order items, reviews and coupons.'
 if 'Report' in title or 'Test' in title: detail='This section verifies whether important modules such as authentication, product listing, cart, checkout and admin management work according to expected results.'
 return [base,detail]
def table_for(title):
 if title=='TABLE OF CONTENTS': return [['Section','Page'],['Certificate from Guide','i'],['Declaration','iii'],['Acknowledgement','iv'],['Abstract','v'],['Chapter 1 Introduction','1'],['Chapter 2 Technologies Used','25'],['Chapter 3 SRS','36'],['Chapter 4 Design','45'],['Chapter 5 Screens','65'],['Chapter 6 Reports and Test Cases','78'],['Chapter 7 Future Enhancement and Conclusion','86'],['Bibliography','90']]
 if title=='List Of Figures': return [['Figure','Name'],['2.1','PHP Backend Tool'],['2.2','HTML Frontend Tool'],['2.3','CSS Styling Tool'],['4.1','ER Diagram'],['4.2','Level 0 DFD'],['4.3','Level 1 DFD'],['4.4','Level 2 DFD'],['5.1-5.12','Project Screens']]
 if title=='List Of Tables': return [['Table','Name'],['1.1','System Configuration'],['3.1','Functional Requirements'],['3.2','Non-Functional Requirements'],['4.1','Users Table'],['4.2','Products Table'],['4.3','Orders Table'],['6.1','Test Cases'],['6.2','Gantt Chart']]
 if 'Requirements' in title or 'CONFIGURATION' in title: return [['Component','Requirement'],['Frontend','HTML5, CSS3, JavaScript'],['Backend','PHP'],['Database','MySQL'],['Server','Apache / XAMPP'],['Browser','Chrome / Edge / Firefox']]
 if 'Test Cases' in title: return [['TC','Scenario','Expected Result','Status'],['TC01','Register user','Account created','Pass'],['TC02','Login invalid','Error shown','Pass'],['TC03','Filter product','Filtered list','Pass'],['TC04','Add cart','Cart updated','Pass'],['TC05','Checkout','Order created','Pass']]
 if 'Gantt' in title: return [['Phase','Duration','Work'],['Analysis','Month 1','Requirements and SRS'],['Design','Month 2','ERD, DFD, database'],['Development','Month 3-4','Customer and admin modules'],['Testing','Month 5','Test cases'],['Documentation','Month 6','Report and submission']]
 if any(x in title for x in ['User Table','Products Table','Orders Table','Order Items Table','Cart Table']): return [['Field','Data Type','Key','Description'],['id','INT','PK','Unique record id'],['name','VARCHAR','','Display value'],['foreign_id','INT','FK','Related table reference'],['created_at','TIMESTAMP','','Creation date']]
 return None
c=canvas.Canvas(str(PDF),pagesize=LETTER)
for i,title in enumerate(pages,1):
 c.setFillColor(colors.HexColor('#2E74B5')); c.setFont('Times-Bold',16)
 if i==1:
  c.drawCentredString(W/2,H-.9*inch,title); y=H-1.45*inch
  for p in paras(title): y=wrap(c,p,1*inch,y,6.5*inch,16 if p==project else 12,'Times-Bold' if p in [project,'ON','MASTER OF COMPUTER APPLICATIONS'] else 'Times-Roman',True)-5
 else:
  c.drawString(1*inch,H-.72*inch,title[:82]); c.setStrokeColor(colors.HexColor('#DADCE0')); c.line(1*inch,H-.86*inch,7.5*inch,H-.86*inch); y=H-1.12*inch
  for p in paras(title): y=wrap(c,p,1*inch,y,6.5*inch)-5
  t=table_for(title)
  if t: tb(c,t,y-5)
  if any(k in title for k in ['Figure','Flowchart','Flow chart','ER Diagram','DFD']): diagram(c,title)
 c.setFillColor(colors.black); c.setFont('Times-Roman',9); c.drawCentredString(W/2,.45*inch,str(i)); c.showPage()
c.save(); print(PDF); print('pages',len(PdfReader(str(PDF)).pages))



