/*********************************************************************
 * TClientSocket, gere la communication pour l'empilement des ordres *
 *                                                                   *
 * ecrit par Jack3D le 10 Aout 2007                                  *
 *********************************************************************/

#include "clientSocket.h"

/************************/
void TClientSocket::fin_connection(char* msg)
/************************/
{
	fprintf(stderr, "fin de connection (%s, errno=%s)\n", msg, strerror(errno));
	close(socket);
	pthread_exit(NULL);
}

/************************/
int TClientSocket::readkey()
/************************/
{
	int ret=0,a=0,b=1;
	while(buf[a]&&b)
	{
		if (buf[a]>='0'&&buf[a]<='9')
			ret=ret*10+buf[a]-'0';
		else
			b=0;
		a++;
	}
	if (!ret) ret=1;
	return ret;
}

/************************/
void TClientSocket::envoi(string str)
/************************/
{
	send(socket,str.c_str(),str.length(),0);
}

/************************/
void TClientSocket::launchThread()
/************************/
{
	int state=0,pos=0,size=1,priority=1;
	bool getinput=false;
	char printfbuf[BUFSIZE	];
	while(size>0)
	{
		if (getinput)
		{
			while(((pos=circbuf->find("\n\0"))<0)&&(size>0))
			{
				size=recv(socket, buf, circbuf->dispo(), 0);//si le buffer circulaire est plein, le thread va mourir et couper la connexion (puisque size=0)
				circbuf->write((unsigned char *)buf,size);
			}
			if (size>0)
			{
				circbuf->read((unsigned char *)buf,pos+1);
				buf[pos]=0;
			}
		}
		if (size>0)
		{
			getinput=false;
			switch (state)
			{
			case 0:
				envoi("enter priority : \0");
				state=1;
				getinput=true;
			break;
			case 1:
				priority=readkey();
				envoi("priority is : \0");
				sprintf(printfbuf,"%d\0",priority);
				envoi(printfbuf);
				envoi("\r\nenter command : \0");
				state=2;
				getinput=true;
			break;
			case 2:
				envoi("command is : \0");
				envoi(buf);
				envoi("\r\n\0");
				TStack::getInstance()->addCommand(priority,buf);
				state=0;
			break;
			default:
				state=0;
			}
		}
	}
}

/************************/
TClientSocket::TClientSocket(int clientSocket)
/************************/
{
	socket=clientSocket;
	circbuf=new TCircBuffer(BUFSIZE);
	signal(SIGPIPE,SIG_IGN);
}

/************************/
TClientSocket::~TClientSocket()
/************************/
{
	delete circbuf;
}

