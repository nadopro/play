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

갱신(update)

삭제(delete)

```