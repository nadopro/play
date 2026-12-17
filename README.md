# 프로그래밍 배우기

**c언어 연습**
```c
#include <stdio.h>

int main()
{
    printf("Hello World\n");

    return 0;
}
```

**정규식(Regular Expression)**
```
Pattern Matching 알고리즘
전화번호
010-12a3-5678 -> 맞다, 틀리다. (True, False)
패턴 매칭 알고리즘 현존 가장 빠른 알고리즘
50년동안 이보다 더 빠른 알고리즘 실패
1. V3 백신프로그램
2. Traffic Monitoring

중요한 규칙
^ : 처음
$ : 마지막을 나타내는 기호
* : all

[abc]  : abc중에 하나
ls *.[ch]

[abc]{2} : abc중에서 2회
ab, cc, cb, kb
[abc]{2,4} : abc중에서 2회에서 4회 추출
ccc, abc, cba, abcc

[abcdef.....xyz]{4, 10} : 소문자 4~10글자
test, desktop, hello, world

[a-z]{4,10}
[a-zA-Z0-9]{4,10}
test12abc, aa44bbb,

010-[0-9]{4}-[0-9]{4}
^010-[0-9]{4}-[0-9]{4}$

휴대폰번호를 입력하세요: _____________
test010-1234-5678test

Why?

현존 하는 패턴매칭 알고리즘 중 가장 빠르다.
당신의 이름을 입력하세요: ____________

洪길동
ㄱ-ㅎ
Unicode : UNI + CODE

1Byte : 8bit , 0000 0000 - 1111 1111 : 256개
2Byte : 2^16, 65,536개
   0000 0000   0000 0000 -> 1111 1111   1111 1111
영어 : a-z, A-Z, 0-9, #$@.... : 120개 정도
한글 : 국어사전에 나열된 순서대로 번호 부여되어 있다.

됬다 -> 됐다   : 11,000글자
ㅁ다 -> 됐다  : 3400글자, 문법에 맞는 폰트만 개발
한자 : 5만자 이상
3Byte : 2^24, 1600만자
4Byte : 2^32 = 2^10 * 2^10 * 2^10 * 4 = 40억

2진법 : 0, 1
0 , 1, 10, 11, 100
5진법 : 0 ~4
0, 1, 2, 3, 4, 10, 11, 12, 13, 14, 20,...
10진법 : 0 ~9
0,...8, 9, 10, 11, ..

16진법 : 0~15
0 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15
0 ................9 A  B  C  D  E   F -> 10, 11 12 13...2F, 30...

첫번째글자

AC00 : 1010 1100 0000 0000 가
AC01 : 각
AC02 : 갂
AC03 : 갃
...
마지막 : 힣

찾기 : Ctrl-F
찾아바꾸기 : Ctrl-H

```

**Database**
```
DBMS : DataBase Management System
Oracle (서버 버전)

MySQL,  MS-SQL (PC 버전)
--> MariaDB (XAMPP)

SQLite (Mobile Version)

H2DB (Memory DB)

NoSQL (MongoDB)

Graph Database

Excel : DB
Sheet : Table 생성 --> Schema
    Field(excel 열) 정의

create table test (
    id      char(20) unique,
    name    char(20),
    pass    char(50),
    birth   date,
    time    datetime
);

삽입(insert)
insert into 테이블명 (필드1, 필드2, ...) values ('값1', '값2', ...);

insert into test (id, name, pass, birth, time) 
    values ('test', '테스트', '1111', '2000-01-01', now());
insert into test (id, name, pass, birth, time) 
    values ('kdhong', '홍길동', '1111', '2000-02-11', now());
insert into test (id, name, pass, birth, time) 
    values ('admin', '관리자', '1111', '2010-11-01', now());
insert into test (id, name, pass, birth, time) 
    values ('sejong', '세종대왕', '1111', '1998-05-15', now());
insert into test (id, name, pass, birth, time) 
    values ('yyjung', '정약용', '1111', '2001-11-11', now());

검색(select)

select 필드1, 필드2,... from 테이블명 where 조건;

select * from test;
select id, name from test where birth > '2000-01-01';
select id, name from test where birth > '2000-01-01'
    order by name asc;


갱신(update)

UPDATE 테이블명 set 필드1='새값1', 필드2='새값2',.... where 조건;

update test set name='홍대감', birth='1988-10-14' 
    where id='kdhong';

삭제(delete)

DELETE FROM 테이블명 where 조건;

delete from test where name='정약용'

```

**질문**
```
현재 로그인 처리가 하드코딩되어있어.
이것을 DB와 연동하고 싶어.
회원테이블(members)의 스키마를 정의해줘.

idx auto_increment primary key,
id unique,
pass char(50) 암호화하지 않음
name ,
day : 회원가입일


만들어진 스키마에 데이터를 자동으로 넣고 싶어.
필수 id(이름) : test(테스트), admin(관리자)
비밀번호 : 1111, 
day : 오늘

이 두개 이외에 데이터 30개를 더 넣고 싶어.
이름은 조선시대 역사 인물을 검색해서 30명을 등록할거야.
아이디는 어떻게 만들어지냐면
홍길동 : kdhong 과 같이, 이름의 이니셜을 각각쓰고 성(Family Name)의 Full name을 사용해
이를 만족하는 sql 스크립트를 만들어줘
```

```sql
CREATE TABLE `members` (
    `idx`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id`   VARCHAR(50) COLLATE utf8mb4_bin NOT NULL,
    `pass` CHAR(50) NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `day`  DATE NOT NULL DEFAULT (CURRENT_DATE),

    PRIMARY KEY (`idx`),
    UNIQUE KEY `uq_members_id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `members` (`id`, `pass`, `name`, `day`) VALUES
    ('test',    '1111', '테스트', CURRENT_DATE),
    ('admin',   '1111', '관리자', CURRENT_DATE),
    ('sglee',   '1111', '이성계', CURRENT_DATE),
    ('djjeong', '1111', '정도전', CURRENT_DATE),
    ('bwlee',   '1111', '이방원', CURRENT_DATE),
    ('grbyeon', '1111', '변계량', CURRENT_DATE),
    ('ysjang',  '1111', '장영실', CURRENT_DATE),
    ('ijjeong', '1111', '정인지', CURRENT_DATE),
    ('smsung',  '1111', '성삼문', CURRENT_DATE),
    ('pnpark',  '1111', '박팽년', CURRENT_DATE),
    ('sjshin',  '1111', '신숙주', CURRENT_DATE),
    ('gjseo',   '1111', '서거정', CURRENT_DATE),
    ('jjkim',   '1111', '김종직', CURRENT_DATE),
    ('sokim',   '1111', '김수온', CURRENT_DATE),
    ('gjjo',    '1111', '조광조', CURRENT_DATE),
    ('sslee',   '1111', '이순신', CURRENT_DATE),
    ('sryu',    '1111', '유성룡', CURRENT_DATE),
    ('sikim',   '1111', '김성일', CURRENT_DATE),
    ('chheo',   '1111', '허초희', CURRENT_DATE),
    ('hblee',   '1111', '이항복', CURRENT_DATE),
    ('sysong',  '1111', '송시열', CURRENT_DATE),
    ('gsjeong', '1111', '정경세', CURRENT_DATE),
    ('dsyun',   '1111', '윤두서', CURRENT_DATE),
    ('mdkim',   '1111', '김만덕', CURRENT_DATE),
    ('dyhong',  '1111', '홍대용', CURRENT_DATE),
    ('jwpark',  '1111', '박지원', CURRENT_DATE),
    ('jgpark',  '1111', '박제가', CURRENT_DATE),
    ('yhhong',  '1111', '홍양호', CURRENT_DATE),
    ('yyjeong', '1111', '정약용', CURRENT_DATE),
    ('hdkim',   '1111', '김홍도', CURRENT_DATE),
    ('ybshin',  '1111', '신윤복', CURRENT_DATE),
    ('jhkim',   '1111', '김정희', CURRENT_DATE)
ON DUPLICATE KEY UPDATE `idx` = `idx`;
```

**db.php만들기**
```
db.php 파일을 만들고 싶어.

dbname : ksu
id : ksu
dbpass : 1111

로 설정되어 있는데, 

$conn = connectDB();
처럼 호출하는 함수를 정의하고 싶어.
mysqli()를 사용해서 접속정보를 return하고 싶어.

closeDB($conn); 와 같이 호출하는 함수도 정의하고 싶어.
모든 파일이 index.php파일을 통과하기 때문에,
index.php 파일의 처음에 
include "db.php";
$conn = connectDB();

를 해서 접속을 한번에 끝내고 싶어.

```

**DB테스트**
```
<ul class="dropdown-menu" aria-labelledby="programmingMenu">
    <li><a class="dropdown-item" href="index.php?cmd=php">PHP</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=c">C</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=dbtest">DB 테스트</a></li>
</ul>

이렇게 dbtest라는 메뉴를 추가했어.
이미 index.php 파일에서 DB 접속은 확인된 상태고,
$conn 곳에 접속정보가 있는 상태야.
즉 dbtest.php 파일을 만들고 싶어.
조금 전 만들어진 members 테이블을 관리하는 페이지야.

상단에는 등록창이 있어.
id, name, pass를 입력, <등록버튼>하는 창이 있어.
아이디의 중복검사는 하지 않을거야.

하단에는 등록된 모든 목록을 순서대로 정리하고 싶어.
표형태로 보여주는데, 
idx, id, name, pass, 비고
목록을 가져올때는 최근것을 먼저 보도록 해 줘.
비고란에는 버튼 두개가 있어.
<수정> <삭제>
만약 수정을 누르면 등록을 위한 상단의 입력부분을 그대로 활용하고
버튼 이름만 <수정>으로 바꾸면 돼.
삭제버튼을 누르면 반드시
'정말 삭제하시겠습니까?'라고 묻고 삭제해 줘.

```

```
현재 login.php 파일은 test, admin으로만 로그인하도록 
하드코딩되어 있어.
이것을 지금 만든 members 테이블과 연동하고 싶어.
mysqli_query()를 사용하고 싶어.
이렇게 동작하도록 login.php 파일을 수정해 줘.
```

**ajax**
```
AJAX : 아약스, 에이작스, 아작스


dbtest.php 파일을 수정하고 싶어.
등록하는 부분과 목록 테이블 사이에 검색창을 하나 놓고 싶어.

사용자가 입력창(keyword)에 텍스트를 입력하면
아이디와 이름에서 현재 입력된 부분과 부분일치되는 모든 데이터를 
목록에 출력하고 싶어.이때 AJAX를 이용하고 싶고
OnKeyUp() 이벤트를 발생해서 아약스로 검색하게 해줘.
검색버튼 옆에 <전체보기> 버튼을 만들어서 클릭하면
원래대로 전체 목록을 보도록 수정해 줘.


이코드를 수정해서, 상단에 등록할때, 아이디가 입력되면
4글자 미만일때는 '4글자 이상입니다'라고 danger로 출력하고
4글자 이상일때는 아약스로 members 테이블과 비교해
사용가능하면 success로 '사용가능합니다.'
반대의 경우 danger로 사용중인 아이디입니다.라고 출력해 줘.
```

**JSON**
```
Data -> Excel, csv
Data -> tsv (tab seperate value)
id	name	age	pass
aa	bb	cc	dd
ee	ff	gg	hh

JSON : JavaScript Object Notation

"키":"값"

{} : 객체
[] : 나열된 목록

{
    "이름":"이도훈", 
    "주소":"가오동",
    "나이": 15,  
    "학교":"군산대학교",
    "홈페이지":"http://ksu.ac.kr",
    "tel":"062-111-1111"  
}

{
    "학생정보":{
        "이름": "이도훈", 
        "주소":"가오동",
        "나이": 15,  
    },
    "학교정보": {
        "이름":"군산대학교",
        "홈페이지":"http://ksu.ac.kr",
        "tel":"062-111-1111"  
    }
    
}


{
    "학생명단": [
        {
            "이름": "이도훈", 
            "학과":"인공지능",
            "나이": 15,  
        }, 
        {
            "이름": "홍길동", 
            "학과":"전자공학과",
            "나이": 18, 
        }, 
        {
            "이름": "홍대감", 
            "학과":"경영학과",
            "나이": 20, 
        }
    ],
    "학교정보": {
        "이름":"군산대학교",
        "홈페이지":"http://ksu.ac.kr",
        "tel":"062-111-1111"  
    }
    
}


JSON의 장점: 컴퓨터, 사람이나 모두 구분하기 쉽다.

인물관계를 JSON으로 만들고 싶어.
노드에는 신사임당, 이율곡, 홍대감, 홍길동, 유성룡, 이순신, 이도훈 이 있어.
관계는
신사임당의 아들 이율곡,
홍대감의 아들 홍길동,
이율곡의 친구 홍길동,
이율곡의 제자 유성룡,
유성룡의 친구 이순신,
이순신의 아들 이도훈

이렇게 인물과 관계를 JSON person.json으로 만들어 줘.




<ul class="dropdown-menu" aria-labelledby="programmingMenu">
    <li><a class="dropdown-item" href="index.php?cmd=php">PHP</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=c">C</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=dbtest">DB 테스트</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=json">JSON</a></li>
    <li><a class="dropdown-item" href="index.php?cmd=network">관계망</a></li>
</ul>

이렇게 메뉴에 json, network을 추가했어.
이중 network.php 파일을 만들고 싶어.
person.json 파일이 현재 같은 폴더에 저장되어 있어.
이 데이터를 이용해서 network diagram으로 그리고 싶어.
d3js의 최신버전을 이용해서
노드와 링크를 표시해 인물관계망을 그래프로 그리고 싶은거야.
노드는 라운드사각형으로 만들고, 그 안에 텍스트를 출력할 거야.
링크는 부모-자식 관계는 빨간색으로 해줘.
친구 사이는 파란색으로 해줘.
사제관계는 녹색으로 해줘.
마우스 휠로 확대, 축소를 하고 싶어.
배경을 마우스로 클릭한 상태에서 이동하면 전체
그래프를 이동하도록 해줘.



이번에는 json.php 파일을 만들고 싶어.
현재 person.json 파일을 읽어서 파일을 로딩할거야.
상단에는
인물추가 ____________ 이름을 입력받고, 등록버튼이 있어.
관계추가 ____src______ --> ____target_______  _____관계_____ 등록버튼이 있어.

관계는 select 창으로 현재 등록된 모든 인물들을 가나다순으로 선택
할 수 있도록 해.
세번째 관계에는 
부모-자식, 사제관계, 친구관계 중 선택할 수 있도록 해 줘.

하단에는 모든 관계를 표 형태로 정리해 줘

표 바로 위에는 "현재까지의 내용을 저장하기" 버튼을 만들어 줘.
버튼이 클릭되면 현재의 노드, 링크관계를 person.json으로 갱신해 줘.
```

**N그램분석**

```
ngram.php 파일을 만들고 싶어.
<textarea> 사용자 텍스트를 입력받고,
옆에 <분석> 버튼을 배치할 거야.
분석 버튼을 누르면, 
문장부호(, . ? !)는 모두 제거해.
입력한 사용자 텍스트를 띄어쓰기나 엔터 단위로 조각을 내.
조각마다 1그램부터 4그램까지 분석을 해.
어떤 단어가 가장 많이 나오는지 출력하고 싶어.
출력은 표 형태로 할건데,

순서, 1그램, 1그램횟수 2그램, 2그램횟수, 3그램, 횟수, 4그램, 횟수
형태로 출력하고 싶어. 상위 랭킹 30위까지 보고 싶어.


만약 조각난 데이터가 "대한민국"이라면
1그램은 대, 한, 민, 국
2그램은 대한, 한민, 민국 처럼 쪼개는 것을 의미해


코드를 수정하고 싶어.
우선 textarea 옆에 버튼의 높이를 textarea와 맞추고 싶어(100%)
2번째는 불필요한 기호를 정확히 다시 정의해야해.
내가 필요한 단어는 한글과 영어, 한자, 숫자를 제외한 나머지는
필요가 없어. 즉 큰따옴표등 특수 기호는 모두 분석대상에서 제거해야 해.
프로그램이 처음 실행되면 입력창에 값을 입력해야하는 불편함이 있으니까, 기본값으로 다음을 사용해 줘.



정부는 통합 대한항공의 출범에 따른 항공 안전관리와 승객 서비스 유지에도 만전을 기한다는 방침이다.
두 항공사가 각각 운영해 온 인력과 장비, 시설, 운항관리체계 등을 하나로 통합하는 과정에서 안전관리의 공백이 발생하지 않도록 지속적인 감독에 나설 계획이다.
홍 장관은 “두 회사의 인력과 장비, 시설을 하나의 안전운항체계로 합치는 과정은 국토교통부가 항공안전법에 따라 검사했다”며 “출범한 뒤에도 안전관리에 빈틈이 없는지 계속 점검하겠다”고 강조했다.
항공사 통합이 단순한 기업 간 결합을 넘어 운항과 정비, 인력 운영 등 항공산업 전반에 걸친 변화인 만큼 안전운항체계의 안정적인 정착이 통합 항공사의 주요 과제가 될 전망이다.
▲ 17일 인천국제공항에서 열린 통합 대한항공 출범식에 참석한 주요 인사들이 행사 진행을 지켜보고 있다. 홍지선 국토교통부 장관은 이날 출범식에 참석해 안전운항체계 확립과 노사 화합, 승객 서비스 수준 유지를 당부했다. (사진, 홍지선 국토부장관 SNS 갈무리)     
통합 대한항공 출범 이후에도 기존 아시아나항공의 예약·발권 시스템을 이전하는 작업은 당분간 이어질 예정이다.
이에 따라 정부는 시스템 통합 과정에서 기존 아시아나항공 이용객들이 불편을 겪지 않도록 서비스 수준을 유지해 줄 것을 대한항공 측에 당부했다.
홍 장관은 “그 과정에서 승객이 불편을 떠안지 않도록 서비스 수준을 지켜 달라고 당부했다”며 “아시아나 항공권을 갖고 계신 분들은 탑승 전에 바뀐 편명을 한 번 확인해 달라”고 안내했다.
이어 “바뀐 건 편명뿐이라고 느끼실 수 있도록, 국토부가 승객의 자리에서 계속 살피겠다”고 덧붙였다.
38년간 대한항공과 함께 대한민국 국적 항공사의 양대 축을 형성해 온 아시아나항공은 이날 통합 대한항공의 출범으로 독자적인 운항 역사를 마무리하게 됐다.
이번 통합은 국내 항공산업의 구조적 변화를 가져오는 동시에 국제 항공시장에서 국적 항공사의 경쟁력을 강화하는 계기가 될 것으로 기대된다.
다만 양사 임직원 간의 조직문화 융합과 고용 안정, 항공 안전관리, 소비자 선택권 보장, 항공 서비스 품질 유지 등은 통합 대한항공이 앞으로 해결해야 할 주요 과제로 꼽힌다.
6년에 걸친 통합 준비 끝에 공식 출범한 통합 대한항공이 대한민국 항공산업의 경쟁력을 높이고 노사와 소비자가 함께 상생하는 성공적인 통합 모델로 자리 잡을 수 있을지 주목된다.


추가적인 개선을 하고 싶어.
최소gram ~ 최대gram까지 선택하고 싶어.
둘다 input type=number로 결정하고 싶어.

min의 최소값은 1
max의 최소값은 1 이고 최대값은 제한이 없어.
그런데 반드시 min <=max 이것을 만족해야 해.
화면에 출력될 때, 최소 출현하는 갯수를 설정하고 싶어.
이 값도 사용자로부터 입력받아. 기본값은 2
또, 화면에 출력되는 표의 라인수도 정하고 싶어.
최소 10부터 10단위로 변경이 가능해.

만약 40라인을 보고 싶은데, 데이터가 35개 밖에 없다면,
35라인에서 멈춰야 해.


분석이 끝나면, 하단에 d3js의 네트워크 다이어그램으로 어휘들의 관계를 그려줘.

예를 들어 "대한민국만세", "대한독립만세"가 있다면

대-대한-대한민-대한민국
    - 대한독 - 대한독립
처럼, 음절이 확장되는 것을 관계로 그리고 싶어.
이때 출현횟수에 따라서 선(링크)의 두께를 조절하고 싶어

```

**게시판**

```
게시판을 위한 스키마를 정의하고 싶어.
테이블명 : board

idx : auto_increment primary key,
bid : 게시판의 번호 예(1:자유게시판, 2:학습게시판)
title : 글제목
html : 작성글내용
id : 작성자 아이디
name : 작성자 이름
notice : 공지여부 (1: 공지, 0: 보통글)
hit : 읽은수,
rec : 추천수
time : 작성한날자와 시간(datetime)
file : 첨부파일
fname : 첨부파일의 원본 이름


이렇게 만들어진 테이블에 데이터를 3개씩 추가하고 싶어.
제목은 테스트1, 테스트2, 테스트3
글내용에는 내용1, 내용2, 내용3
작성자 id : test, 이름: 테스트
현재 등록한 스크립트를 만들어줘.
```

```sql
CREATE TABLE `board` (
    `idx`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `bid`    INT UNSIGNED NOT NULL COMMENT '게시판 번호: 1=자유게시판, 2=학습게시판',
    `title`  VARCHAR(255) NOT NULL,
    `html`   MEDIUMTEXT NOT NULL,
    `id`     VARCHAR(50) COLLATE utf8mb4_bin NOT NULL COMMENT '작성자 아이디',
    `name`   VARCHAR(50) NOT NULL COMMENT '작성 당시 표시 이름',
    `notice` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=일반글, 1=공지',
    `hit`    INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '조회수',
    `rec`    INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '추천수',
    `time`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '작성 일시',
    `file`   VARCHAR(255) DEFAULT NULL COMMENT '서버에 저장한 첨부파일명',
    `fname`  VARCHAR(255) DEFAULT NULL COMMENT '업로드 당시 원본 파일명',

    PRIMARY KEY (`idx`),
    KEY `ix_board_list` (`bid`, `notice`, `idx`),
    CONSTRAINT `chk_board_notice` CHECK (`notice` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `board` (`bid`, `title`, `html`, `id`, `name`)
VALUES
    (1, '테스트1', '내용1', 'test', '테스트'),
    (1, '테스트2', '내용2', 'test', '테스트'),
    (1, '테스트3', '내용3', 'test', '테스트'),
    (2, '테스트1', '내용1', 'test', '테스트'),
    (2, '테스트2', '내용2', 'test', '테스트'),
    (2, '테스트3', '내용3', 'test', '테스트');
```

```
board.php 파일을 만들고 싶어.
이 파일은 항상 bid=1, bid=2와 같이 게시판 정보를 필수로 전달할거야.
여기에는 기능이 목록보기, 글쓰기, 내용보기 등의 기능이 있어.
기능이 제공되지 않으면 기본값은 목록보기야.
이 기능을 구분하기 위한 정보로 mode를 사용할거야.

mode == "list" 목록보기
한페이지당 10개씩 데이터를 가져올거야.
가져오는 순서 공지글을 가장먼저가져오고, 최근글을 먼저 보여줘.
표형태로 보여줄건데,
순서, 제목, 작성자, 첨부, 작성일, 읽음
이런 형태로 보여줄거야.
만약에 스마트폰에서 본다면
제목과 작성자만 보여줘.
제목을 클릭하면 글 내용보기(mode = show)로 이동할거야.
하단에는 "글쓰기"버튼을 배치해.
글이 많은 경우를 위해서 페이지별로 보여줘야해.
글쓰기 버튼을 클릭하며 mode="write"로 이동해야해.


mode == "write" 글쓰기
글쓰기는 회원 로그인 한 사람만 사용할 수 있어.
제목, 내용을 입력받아야 해.
작성자 이름은 현재 로그인한 아이디와 이름을 활용해서 자동으로 입력해 줘.
하단에는 파일 첨부할 수 있게 해 줘.
파일 첨부 아래쪽에는 
<등록버튼> <목록보기> 버튼을 배치해.

만약 등록버튼을 누르면 앞에서 정의한 스키마에 저장하고 싶어.
그런데 첨부파일은 이름이 중복되는 방지하기 위해
원본 파일이름이 test.jpg 라면
file : yyyy-mm-dd-hhmmss.jpg 형태로 저장하고
fname : test.jpg를 저장해
저장되는 위치는 ./data/board/게시판id 에 저장하면 돼.


mode == "show" 내용보기
내용보기에는 다음과 같이 보여줘.
제목 :-----
작성자 : 홍길동, 작성일 : ______, 읽음: ____
내용:

내용은 아무리 내용이 적어도 최소한 300px 정도의 공간을 할당해 줘. 만약에 첨부한 파일이 이미지인 경우라면, 텍스트 아래에
이미지를 보여줘.

내용아래에는 
첨부파일 여부를 화면보여주고,
클릭하면 원본파일이름으로 다운로드 할 수 있게 해 줘.
아래에는
이전글과 다음글을 배치해 줘.
그 아래에는
<목록> <수정> <삭제> 버튼을 만드는데,
수정, 삭제는 글을 작성한 사람이거나, 관리자일 때만 보여줘
삭제버튼을 클릭하면 "정말로 삭제하시겠습니까?"라고 묻고나서
삭제해야 해. 첨부파일이 있는 경우에는 첨부파일까지 삭제해야 해.
```

**material-icons**
```
구글 검색: material-icons

목록보기에서 첨부파일이 있는 경우에 "있음"처럼 보여주고 있어.
material-icons의 Download로 보여줘. 없는 경우에는 아무것도 표시하지마.

지금 현재 모들 링크가 파란색 밑줄로 표시되고 있는데, 일반텍스트처럼 보여줘. (이전글 다음글 포함)
내용보기에서 이전글 다음글이 배치가 이상해.
이전글 : 글제목
다음글 : 글제목 
과 같이 두 줄로 표시하고, 링크의 색과 밑줄도 없애줘.


댓글달기를 만들고 싶어.

1. 안녕하세요? (1)
내용보기..

제목...
내용.....


........(댓글)...... 수정/삭제


가장 먼저 할 일:
데이터베이스 테이블을 만들기


2. IP주소를 데이터베이스테이블 만들때 추가하지 않았어.
ip char(20)테이블에 추가하고 싶다..
글내용에서,, 이 아이피 주소를 블랙리스트에 추가하기 기능


```