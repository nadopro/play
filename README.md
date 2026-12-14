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