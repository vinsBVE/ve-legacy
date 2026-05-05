/*********************************************************************
 * TClientSocket, gere la communication pour l'empilement des ordres *
 *                                                                   *
 * ecrit par Jack3D le 10 Aout 2007                                  *
 *********************************************************************/

#ifndef CLIENTSOCKET_H
#define CLIENTSOCKET_H
#include "config.h"

#ifdef HAVE_SYS_SOCKET_H
#include <sys/socket.h>
#endif
#ifdef HAVE_ARPA_INET_H
#include <arpa/inet.h>
#endif
#ifdef HAVE_ERRNO_H
#include <errno.h>
#endif
#ifdef HAVE_SIGNAL_H
#include <signal.h>
#endif

#include "circbuffer.h"
#include "TStack.h"

using namespace std;

class TClientSocket
{

private:
	enum {BUFSIZE=4096};
	int socket;
	char buf[BUFSIZE];
	int key;
	TCircBuffer *circbuf;

	void fin_connection(char* msg);
	int readkey();
	void my_fgets();
	void envoi(string str);

public:
	void launchThread();
	TClientSocket(int clientSocket);
	~TClientSocket();

};

#endif // CLIENTSOCKET_H
