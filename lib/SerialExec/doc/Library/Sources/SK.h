// *********************************************************************************
//
// Copyright 2006, 2007 Jean-Sébastien Gonsette (jsg@quantic-storm.com)
//
// *********************************************************************************
// This file is part of libSock.
//
// libSock is free library; you can redistribute it and/or modify it.
//
// libSock is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
// *********************************************************************************

#ifndef DEF_SK
#define DEF_SK

//=================================================================
//
// I - N - C - L - U - D - E
//
//=================================================================

#include "LIBsock.h"
#include "Tools.h"
#include "SKdef.h"

#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)	

#include "Winsock2.h"

#endif



//=================================================================
//
// D - E - F - I - N - E
//
//=================================================================


#define SK_VERSION			"LIBSOCK - Sockets - Version 1.0"


// =================================================================
//
// P - R - O - T - O - T - Y - P - E -S
//
// =================================================================


int inline Sock_SetBlockMode (int sock, bool blocking);


// ----------------------------------------------------------------------------------------------------------
// Socket Connection Points
// Une instance d'un SCP permet d'établir une connexion en tant que client ou n connection en tant que
// serveur a partir d'un port d'ecoute
// ----------------------------------------------------------------------------------------------------------

class C_SCP
{
public :
	
	C_SCP (unsigned int maxLink);
	~C_SCP ();
	
	SockError Listen (bool state, unsigned int maxWaiting, unsigned int port);
	SockError Accept (int waitTime, unsigned int *pIDLink);
	SockError Connect (int waitTime, char* addr, unsigned int port, unsigned int *pIDLink);
	SockError Disconnect (unsigned int IDLink, int waitTIme_ms);

	SockError GetLinkInfo (unsigned int IDLink, char* addr, unsigned int addrLength, unsigned int *pPort);
	void GetLinkList (unsigned int *pBufferID, unsigned int *pLength);
	
	int ReserveLink (unsigned int IDlink, bool modeReading);
	bool ReleaseLink (unsigned int IDlink, bool modeReading);
	unsigned int GetSocketID (int socket);

	// ID du point de connexion
	unsigned int ID;

private :

	enum e_mode {M_FREE, M_CLIENT, M_SERVER};
	e_mode w_mode;

	// Socket d'ecoute
	int w_listenSock;


	// Sockets pour les differents liens
	// ID pour les diffrents liens
	int *w_pTabSockLink;
	unsigned int *w_pTabLinkID;
	
	// Drapeaux d'utilisation lecture/ecriture des liens
	bool *w_pTabUsedForRead;
	bool *w_pTabUsedForWrite;
	
	// Nombre max de liens
	unsigned int w_maxLink;

	// Dernier ID attribue
	unsigned int w_lastID;

	// Section critique
	C_Mutex w_mtInternal;
	C_CS w_mtCS;

	// mis a true si les differents threads doivent quitter les fonctions
	bool w_quit;

};



// ----------------------------------------------------------------------------------------------------------
// Sockets
// Permet de gerer plusieurs SCP
// ----------------------------------------------------------------------------------------------------------
class C_Sockets
{
public :

	C_Sockets (unsigned int maxCS);
	~C_Sockets ();

	unsigned long GetID () {return w_ID;}

	SockError NewServer (unsigned int maxLink, unsigned int *pID);
	SockError NewClient (unsigned int *pID);
	SockError DeleteCS (unsigned int ID);

	SockError Listen (unsigned int ID, bool state, unsigned int maxWaiting, unsigned int port);
	SockError Accept (unsigned int ID, int waitTime, unsigned int *pIDLink);
	SockError Connect (unsigned int ID, int waitTime, char* addr, unsigned int port, unsigned int *pIDLink);
	SockError Disconnect (unsigned int ID, unsigned int IDLink);

	SockError Write (unsigned int ID, unsigned int IDlink, unsigned char *pData, int *pLength, int waitTime_ms);
	SockError Read (S_ReadList *pList, unsigned int listLength, unsigned char *pBuffer, int *pLength, int waitTime_ms, S_ReadList *pIDRead, bool dontBlockIfData = false);

private :

	// Cherche un client/serveur en fonction de son ID
	bool FindCS (unsigned int ID, unsigned int *pIdx);

	//  ID, pointeur sur soi meme
	unsigned long w_ID;

	// Tableau de SCP ainsi que le mode (client ou serveur)
	unsigned int w_maxCS;
	C_SCP **w_pTabSCP;
	bool *w_pTab_C_S;
	
	// Section critique
	C_CS w_mtCS;

	// Dernier ID attribue
	unsigned int w_lastID;
};



#endif
