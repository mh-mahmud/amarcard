name, secrate


insert into `extensions` (`context`, `exten`, `priority`, `app`, `appdata`) values('from-sip','xxxx','1','set','CALLFILENAME=${STRFTIME(${EPOCH},,%Y-%m-%d_%H-%M-%S)}_${CALLERID(num)}_${EXTEN}');
insert into `extensions` (`context`, `exten`, `priority`, `app`, `appdata`) values('from-sip','xxxx','2','Monitor','wav,/store/cdr/monitor/${CALLFILENAME},m');
insert into `extensions` (`context`, `exten`, `priority`, `app`, `appdata`) values('from-sip','xxxx','3','Set','CDR(userfield)=${CALLFILENAME}.wav');
insert into `extensions` (`context`, `exten`, `priority`, `app`, `appdata`) values('from-sip','xxxx','4','Dial','SIP/${EXTEN},60,tr');
insert into `extensions` (`context`, `exten`, `priority`, `app`, `appdata`) values('from-sip','xxxx','5','Hangup','');


insert into `queue_member_table` ( `membername`, `queue_name`, `interface`, `penalty`, `paused`) values('SIP/xxxx@from-sip','my_queue','SIP/xxxx','0','0');