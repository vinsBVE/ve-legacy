/*****************************************************************************
* serialexec : stockage, filtrage et execution de ligne de commande en masse *
* pour linux seulement !                                                     *
* ecrit par Jack3D le 9 Aout 2007                                            *
******************************************************************************/

#include "linkedlist.h"
#include "clientSocket.h"
#include "circbuffer.h"
#include "TStack.h"
#include "config.h"

#ifdef HAVE_STDIO_H
#include <stdio.h>
#endif
#ifdef HAVE_ERRNO_H
#include <errno.h>
#endif
#ifdef HAVE_SYS_SOCKET_H
#include <sys/socket.h>
#endif
#ifdef HAVE_ARPA_INET_H
#include <arpa/inet.h>
#endif
#ifdef HAVE_SIGNAL_H
#include <signal.h>
#endif

enum {BUFSIZE=4096};

typedef struct
{
	int socket;
	bool active;
	pthread_t idThread;
	TClientSocket *CS;
/************************/
}TClientThread;
/************************/

/************************/
void fatal_error(const char* msg)
/************************/
{
  fprintf(stderr, "%s (errno: %s)\n", msg, strerror(errno));
  exit(1);
}

/************************/
void envoi(int socket,string str)
/************************/
{
	send(socket,str.c_str(),str.length(),0);
}

/************************/
int TCPServer(int port,int maxconnex)
/************************/
{
  int listen_fd;           /* socket */
  struct sockaddr_in addr; /* adresse IPv4 d'coute */
  int one = 1;             /* utilis avec setsockopt */

  /* cre une socket TCP */
  listen_fd = socket(PF_INET, SOCK_STREAM, 0);
  if (listen_fd==-1) fatal_error("echec de socket");

  /* vite le dlai entre deux bind successifs sur le mme port */
  if (setsockopt(listen_fd, SOL_SOCKET, SO_REUSEADDR, &one, sizeof(one))==-1)
    fatal_error("echec de setsockopt(SO_REUSEADDR)");

  /* remplit l'adresse addr */
  memset(&addr, 0, sizeof(addr));  /* initialisation  0 */
  addr.sin_family = AF_INET;       /* adresse Internet */
  addr.sin_port   = htons(port);   /* port: 2 octets en ordre de rseau */
  /* on accepte les connections sur toutes les adresses IP de la machine */
  addr.sin_addr.s_addr = htonl(INADDR_ANY);

  /* ancre listen_fd  l'adresse addr */
  if (bind(listen_fd, (const struct sockaddr*) &addr, sizeof(addr))==-1)
    fatal_error("echec de bind");

  /* transforme liste_fd en une socket d'coute */
  if (listen(listen_fd, maxconnex)==-1)
    fatal_error("echec de listen");

  fprintf(stderr, "Serveur actif sur le port %i\n", port);

  return listen_fd;
}

/************************/
void *launchClientThread(void *arg1)
/************************/
{
	TClientThread *datas=(TClientThread *)arg1;
	datas->CS=new TClientSocket(datas->socket);
	datas->CS->launchThread();
	delete datas->CS;
	datas->active=false;
	close(datas->socket);
	pthread_exit(NULL);
	return NULL;
}

/************************/
void *launchExecThread(void *arg1)
/************************/
{
	string comm;
	unsigned int a;
	char *str;
	bool running=true;
	int ret;
	while(1)
	{
		while((comm=TStack::getInstance()->getNextExecCommand())!="\0")
		{
			if (comm=="stop\0") running=false;
			if (comm=="start\0") running=true;
		}
		if (running)
			comm=TStack::getInstance()->getNextCommand();
		else
			comm="\0";
		if (comm!="\0")
		{
			str=(char *)comm.c_str();
			for(a=0;a<comm.length();a++)
				if (str[a]<32) str[a]=32;// correction des caracteres speciaux, et au passage suppression du \r\n de fin qui perturbe le system()
			ret=system(str);
			if (ret) TStack::getInstance()->addError(str,strerror(ret),TStack::getInstance()->getLastPriority());
		}
		else
		{
			sleep(10);
		}
	}
	return NULL;
}

/************************/
void *launchAdminThread(void *arg1)
/************************/
{
	string comm;
	int a,*i=(int *)arg1,adminSocket=*i,adminClientSocket,state,pos,size;
	bool getinput;
	char printfbuf[BUFSIZE];
	char buf[BUFSIZE];
	TStats *stats;
	TStackStats *stackstats;
	TCircBuffer circbuf;
	while(1)
	{
		adminClientSocket = accept(adminSocket, NULL, 0);
		if (adminClientSocket==-1) {
			if (errno==EINTR || errno==ECONNABORTED) continue; /* non fatal */
			fatal_error("echec de accept");
		}
		size=1;
		state=0;
		pos=0;
		size=1;
		getinput=false;
		while(size>0)
		{
			if (getinput)
			{
				while(((pos=circbuf.find("\n\0"))<0)&&(size>0))
				{
					size=recv(adminClientSocket, buf, BUFSIZE, 0);
					circbuf.write((unsigned char *)buf,size);
				}
				if (size>0)
				{
					circbuf.read((unsigned char *)buf,pos+1);
					for(a=0;a<pos;a++)
						if (buf[a]<32) buf[a]=32;
					buf[pos]=0;
					comm=buf;
				}
			}
			if (size>0)
			{
				getinput=false;
				switch (state)
				{
				case 0:
					envoi(adminClientSocket,"---------------------------------------------\r\n\0");
					envoi(adminClientSocket,"serialexec Administration :\r\n\0");
					envoi(adminClientSocket,"---------------------------\r\n\0");
					envoi(adminClientSocket,"stat : stats generales\r\n\0");
//					envoi(adminClientSocket,"list <n� priorite> : donne la liste des ordres en cours, ceci BLOQUE le programme pendant le listing\r\n\0");
					envoi(adminClientSocket,"error : donne la liste des erreurs ATTENTION la liste n'est visible qu'UNE fois\r\n\0");
					envoi(adminClientSocket,"stop : met en pause l'executeur\r\n\0");
					envoi(adminClientSocket,"start : l'executeur se remet a travailler \r\n\0");
					envoi(adminClientSocket,"\r\n\0");
					envoi(adminClientSocket,"pour quitter, deconnectez vous\r\n\0");
					envoi(adminClientSocket,"> \0");
					state=1;
					getinput=true;
				break;
				case 1:
					if (comm.substr(0,4)=="stat\0") state=2;
//					if (comm.substr(0,4)=="list\0") state=3;
					if (comm.substr(0,5)=="error\0") state=4;
					if (comm.substr(0,4)=="stop\0") state=5;
					if (comm.substr(0,5)=="start\0") state=6;
					if (state==1) state=0;
				break;
				case 2:
					envoi(adminClientSocket,"---------------------------------------------\r\n\0");
					envoi(adminClientSocket,"stats generales\r\n\0");
					stats=TStack::getInstance()->getGeneralStats();
					sprintf(printfbuf,"il y a %d pile(s)\r\n\0",stats->stackstats.size());
					envoi(adminClientSocket,printfbuf);
					stats->stackstats.gotobegin();
					a=0;
					while(stackstats=stats->stackstats.getnext())
					{
						sprintf(printfbuf,"pile n�%d priorit� %d, %d ordres a executer\r\n\0",a,stackstats->priority,stackstats->countCommands);
						envoi(adminClientSocket,printfbuf);
						a++;
					}
					envoi(adminClientSocket,"\r\n\0");
					delete stats;
					state=0;
				break;
				case 3:
					envoi(adminClientSocket,"liste ...\r\n\r\n\0");
					state=0;
				break;
				case 4:
					envoi(adminClientSocket,"---------------------------------------------\r\n\0");
					envoi(adminClientSocket,"liste des erreurs\r\n\0");
					while ((comm=TStack::getInstance()->getNextError())!="\0")
					{
						envoi(adminClientSocket,comm);
						envoi(adminClientSocket,"\r\n\0");
					}
					state=0;
				break;
				case 5:
					envoi(adminClientSocket,"---------------------------------------------\r\n\0");
					envoi(adminClientSocket,"pause de l'executeur\r\n\r\n\0");
					TStack::getInstance()->addExecCommand("stop\0");
					state=0;
				break;
				case 6:
					envoi(adminClientSocket,"---------------------------------------------\r\n\0");
					envoi(adminClientSocket,"reactivation de l'executeur\r\n\r\n\0");
					TStack::getInstance()->addExecCommand("start\0");
					state=0;
				break;
				default:
					state=0;
				}
			}
		}
	}
	return NULL;
}

/************************/
int main(int argc,char **argv)
/************************/
{
	int serverSocket,adminSocket;
	int clientSocket,a;
	printf(PACKAGE_NAME);
	printf(" version ");
	printf(PACKAGE_VERSION);
	printf(" / bug report ");
	printf(PACKAGE_BUGREPORT);
	printf("\n");
	TList<TClientThread> threadList;
	TClientThread *clientThread;
	pthread_t execIdThread,adminIdThread;
/*
	pthread_attr_t *attr=new pthread_attr_t;
	pthread_attr_init(attr);
	pthread_attr_setstacksize (attr, 20000);
*/
	errno = pthread_create(&execIdThread, NULL, launchExecThread, NULL);
	if (errno) fatal_error("echec de pthread_create");
	serverSocket=TCPServer(7412,15);
	adminSocket=TCPServer(7413,1);
	errno = pthread_create(&adminIdThread, NULL, launchAdminThread, &adminSocket);
	if (errno) fatal_error("echec de pthread_create");
	while(1)
	{
		clientSocket = accept(serverSocket, NULL, 0);
		if (clientSocket==-1) {
			if (errno==EINTR || errno==ECONNABORTED) continue; /* non fatal */
			fatal_error("echec de accept");
		}
		a=threadList.size();
		threadList.gotoend();
		while((clientThread=threadList.getprevious()))
		{
			a--;
			if (clientThread->active)
			{
				if (pthread_kill(clientThread->idThread,0)) // les threads morts sont nettoyé de la ram
				threadList.remove(a);
			}
			else
				threadList.remove(a);
		}
		clientThread=new TClientThread();
		threadList.insert(clientThread,-1,true);
		clientThread->socket=clientSocket;
		clientThread->active=true;
/*
		pthread_attr_destroy(attr);
		delete attr;
		attr=new pthread_attr_t;
		pthread_attr_init(attr);
		pthread_attr_setstacksize (attr, 20000);
*/
		errno = pthread_create(&(clientThread->idThread), NULL, launchClientThread, clientThread);
		pthread_detach(clientThread->idThread);
		if (errno) fatal_error("echec de pthread_create");
		if (pthread_kill(execIdThread,0))
		{
			errno = pthread_create(&execIdThread, NULL, launchExecThread, NULL);
			if (errno)
				fatal_error("echec de pthread_create");
			else
				TStack::getInstance()->addError("\0","l'executeur a red�marr�",0);
		}
		if (pthread_kill(adminIdThread,0))
		{
			errno = pthread_create(&execIdThread, NULL, launchExecThread, NULL);
			if (errno)
				fatal_error("echec de pthread_create");
			else
				TStack::getInstance()->addError("\0","l'administrateur a red�marr�",0);
		}
	}
}
