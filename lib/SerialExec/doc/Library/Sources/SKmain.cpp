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



#include "SK.h"
#include <stdio.h>



#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)


#pragma comment(lib, "ws2_32.lib")



#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

	#include <sys/socket.h>
	#include <sys/types.h>
	#include <netinet/in.h>
	#include <arpa/inet.h>
	#include <unistd.h>
	#include <fcntl.h>
	#include <netdb.h>

	#define WSAEWOULDBLOCK	EWOULDBLOCK
	#define INVALID_SOCKET	-1
	#define SOCKET_ERROR	-1
	#define closesocket		close

#endif 



// ===========================================================================================================
//
// C L A S S E   C _ S O C K E T S
//
// ===========================================================================================================



// ===========================================================================
// FONCTIONS PUBLIQUES
// ===========================================================================

// -----------------------------------------------------------------
// Constructeur / destructeur
// -----------------------------------------------------------------
C_Sockets::C_Sockets (unsigned int maxCS)
{
	unsigned int i;

	if (maxCS == 0) maxCS = 1;
	w_maxCS = maxCS;

	w_pTabSCP = new C_SCP* [maxCS];
	w_pTab_C_S = new bool [maxCS];

	for (i = 0; i < maxCS; i ++)
		w_pTabSCP [i] = NULL;

	w_lastID = 0;
}

C_Sockets::~C_Sockets ()
{
	unsigned int i;

	for (i = 0; i < w_maxCS; i ++)
		if (w_pTabSCP [i] != NULL) delete w_pTabSCP [i];

	delete [] w_pTabSCP;
	delete [] w_pTab_C_S;
}


// -----------------------------------------------------------------
// NEWSERVER
// Cree un nouveau serveur
//
// -> maxLink				: Nombre maximum de connexion que le serveur pourra gerer
//
// <- pID					: ID du serveur nouvellement cree
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::NewServer (unsigned int maxLink, unsigned int *pID)
{
	SockError er;
	unsigned int i;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxCS; i ++)
			if (w_pTabSCP [i] == NULL) break;

		if (i >= w_maxCS)
		{
			w_mtCS.LeaveCS ();
			
			er.errorCode=ERROR_MAXCLIENTSERVER_REACHED;
			return er;
		}

		w_pTabSCP [i] = new C_SCP (maxLink);
		w_pTab_C_S [i] = false;

		w_pTabSCP [i]->ID = ++w_lastID;
		if (pID != NULL) *pID = w_pTabSCP [i]->ID;
	}
	w_mtCS.LeaveCS ();

	return er;
}



// -----------------------------------------------------------------
// NEWCLIENT
// Cree un nouveau client
//
// <- pID					: ID du client nouvellement cree
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::NewClient (unsigned int *pID)
{
	SockError er;
	unsigned int i;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxCS; i ++)
			if (w_pTabSCP [i] == NULL) break;

		if (i >= w_maxCS)
		{
			w_mtCS.LeaveCS ();
	
			er.errorCode=ERROR_MAXCLIENTSERVER_REACHED;
			return er;
		}

		w_pTabSCP [i] = new C_SCP (1);
		w_pTab_C_S [i] = true;

		w_pTabSCP [i]->ID = ++w_lastID;
		if (pID != NULL) *pID = w_pTabSCP [i]->ID;
	}
	w_mtCS.LeaveCS ();

	return er;
}


// -----------------------------------------------------------------
// DELETECS
// Destruction d'un Client/Serveur
//
// -> ID					: ID du client/Serveur a detruire
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::DeleteCS (unsigned int ID)
{
	SockError er;
	unsigned int i;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxCS; i ++)
			if (w_pTabSCP [i] != NULL && w_pTabSCP [i]->ID == ID) break;

		if (i >= w_maxCS)
		{
			w_mtCS.LeaveCS ();
	
			er.errorCode=ERROR_INVALID_ID;
			return er;
		}

		delete w_pTabSCP [i];
		w_pTabSCP [i] = NULL;
	}
	w_mtCS.LeaveCS ();

	return er;
}



// -----------------------------------------------------------------
// LISTEN
// Active ou non l'ecoute sur un socket serveur
//
// -> ID					: ID du serveur sur lequel faire le listen
// -> state					: Ecoute active ou non
// -> maxWaiting			: si <<state=true>>, nombre maximal de connection en attente d'acceptation
// -> port					: si <<state=true>>, port sur lequel realiser l'ecoute
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::Listen (unsigned int ID, bool state, unsigned int maxWaiting, unsigned int port)
{
	SockError er;
	unsigned int idx;

	// Recherche Serveur
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}

		if (w_pTab_C_S [idx] == true)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_NOT_SERVER;
			return er;
		}

	}
	w_mtCS.LeaveCS ();

	// Listen
	return w_pTabSCP [idx]->Listen (state, maxWaiting, port);
}



// -----------------------------------------------------------------
// ACCEPT
// Permet d'autoriser une connexion entrante (si listen est actif)
//
// -> ID					: ID du serveur sur lequel faire le accept
// -> waitTime_ms			: Temps d'attente maximal en ms
//
// <- pIDLink				: ID du lien nouvellement cree (ou 0 sinon)
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::Accept (unsigned int ID, int waitTime, unsigned int *pIDLink)
{
	SockError er;
	unsigned int idx;

	// Recherche Serveur
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}

		if (w_pTab_C_S [idx] == true)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_NOT_SERVER;
			return er;
		}

	}
	w_mtCS.LeaveCS ();

	// Accept
	return w_pTabSCP [idx]->Accept (waitTime, pIDLink);
}


// -----------------------------------------------------------------
// CONNECT
// Permet de se connecter a un serveur
//
// -> ID				: ID du client sur lequel faire le connect
// -> waitTime			: Temps maximal d'attente pour se connecter (ms)
// -> addr				: Adresse du serveur
// -> port				: Numero de port
//
// <- pIDLink			: ID du lien cree si la connection reussi (0 sinon)
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::Connect (unsigned int ID, int waitTime, char* addr, unsigned int port, unsigned int *pIDLink)
{
	SockError er;
	unsigned int idx;

	// Recherche Client
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}

		if (w_pTab_C_S [idx] == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_NOT_CLIENT;
			return er;
		}

	}
	w_mtCS.LeaveCS ();

	// Connect
	return w_pTabSCP [idx]->Connect (waitTime, addr, port, pIDLink);
}



// -----------------------------------------------------------------
// DISCONNECT
// Permet de se fermer un lien particulier ou tous les liens
//
// -> ID				: ID du client / serveur sur lequel faire la deconnexion
// -> IDLink			: ID du lien a fermer 
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::Disconnect (unsigned int ID, unsigned int IDLink)
{
	SockError er;
	unsigned int idx;

	// Recherche Client
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}
	}
	w_mtCS.LeaveCS ();

	// Disconnect
	return w_pTabSCP [idx]->Disconnect (IDLink, 0);
}



// -----------------------------------------------------------------
// WRITE
// Ecriture de donnees sur un lien
//
// --> ID :					ID du client/serveur concerne
// --> IDlink :				ID du lien sur le client/serveur sur lequel ecrire
// --> pData :				Adresse des donnees a ecrire
// --> waitTime_ms :		Timeout pour l'ecriture des donnees (-1 = infini)
//
// <-> pLength :			Doit contenir initialement le nombre d'octets a envoyer. Apres l'appel il contient
//							le nombre d'octets reellement envoyes
//
// Retour :					Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_Sockets::Write (unsigned int ID, unsigned int IDlink, unsigned char *pData, int *pLength, int waitTime_ms)
{
	SockError er;
	int error;
	unsigned int idx;
	unsigned int numWrite, t1, t2;
	int sockWrite;
	int result;
	timeval tv;
	fd_set fdset;

	t1 = GetTime_tick ();


	// Recherche du client/serveur
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == false)
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}

		// On recupere et on reserve le socket
		sockWrite = w_pTabSCP [idx]->ReserveLink (IDlink, false);
	}
	w_mtCS.LeaveCS ();

	
	if (sockWrite == -1)
	{
		er.errorCode = ERROR_INVALID_ID;
		return er;
	}
	if (sockWrite == -2)
	{
		er.errorCode = ERROR_SOCKET_USED;
		return er;
	}


	// Mode non bloquant
	result = Sock_SetBlockMode (sockWrite, false);

	if (result != 0) 
	{
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

		er.errorCode = ERROR_IOCTLSOCKET_FAILED;
		er.subErrorCode = WSAGetLastError ();

#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

		er.errorCode = ERROR_IOCTLSOCKET_FAILED;
		er.subErrorCode = errno;

#endif
		// Restitution
		w_pTabSCP [idx]->ReleaseLink (IDlink, false);
		return er;
	}



	// Envoi des donnnees
	numWrite = 0;

	do
	{
		result = send (sockWrite, (char*) pData, *pLength - numWrite, 0);
		
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		

		
			error = WSAGetLastError ();	
		
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
		
			error = errno;	

		#endif

		// Des donnees ont ete envoyees
		if (result > 0)
		{
			pData += result;
			numWrite += result;
		}

		// Pas de donnees transmises car saturation
		else if (error == WSAEWOULDBLOCK)
		{
			t2 = GetTime_tick ();

			// Expiration du temps imparti
			if (waitTime_ms >= 0 && (unsigned int) waitTime_ms <= (t2 - t1))
			{
				break;
			}

			// select permet d'attendre que le socket sprecifie soit pret
			// pour accepter un appel a <<send>> sans bloquer ni rater
			FD_ZERO (&fdset);
			FD_SET (sockWrite, &fdset);

			if (waitTime_ms >= 0) 
			{
				if ((unsigned int) waitTime_ms > (t2-t1))
				{
					tv.tv_sec = (waitTime_ms  - (t2-t1) ) / 1000;
					tv.tv_usec = ( (waitTime_ms - (t2-t1))  % 1000) * 1000;
				}
				else
				{
					tv.tv_sec = 0;
					tv.tv_usec = 0;
				}
				result = select (sockWrite +1, NULL, &fdset, NULL, &tv);
			}
			else
				result = select (sockWrite +1, NULL, &fdset, NULL, NULL);

			// Le temps a expire
			if (result == 0) 
			{
				break;
			}
			// Erreur
			if (result == SOCKET_ERROR )
			{
				er.errorCode = ERROR_SELECT_FAILED;
				
				#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
					
					er.subErrorCode = WSAGetLastError ();	
				
				#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				
					er.subErrorCode = errno;	

				#endif

				break;
			}
		}
		// Erreur
		else
		{
			er.errorCode = ERROR_SEND_FAILED;
			er.subErrorCode = error;

			break;
		}
	}
	while (numWrite < (unsigned int) *pLength);


	// restitution du socket
	w_mtCS.EnterCS ();
	{
		if (FindCS (ID, &idx) == true)
			w_pTabSCP [idx]->ReleaseLink (IDlink, false);
	}
	w_mtCS.LeaveCS ();

	// Nombre de donnees reelement ecrites
	*pLength = (int) numWrite;

	return er;
}


// -----------------------------------------------------------------
// READ
// Lectures de donnees sur un lien. La fonction essaie de lire au maximum <<pLenth>> octets. Si des octets sont reçus
// sur l'un des liens specifies, seul ce lien continuera a etre en ecoute si on a pas atteint le nombre d'octets demandes
//
// --> pList :				Adresse d'une liste de couple ID-IDlink identifiant les liens sur lesquels se mettre en ecoute
//							IDlink == 0 signifie de se mettre en ecoute de tous les liens associes au client/serveur ID
// --> listLength :			Longueur de pList
// <-> pLength :			Nombre d'octets a lire sur l'un des liens. Apres l'appel il contient le nombre d'octets lus reellement (-1 = deconnexion)
// --> waitTime_ms :		Timeout pour l'ecriture des donnees (-1 = infini)
// --> dontBlockIfData :	Si des donnees ont deja ete reçues sur un lien mais que <<pLength>> n'est pas atteint, la fonction ne sera plus 
//							bloquante et rendra la main	s'il n'y a plus de donnees a lire dans l'immediat
//
// <-- pBuffer :			Adresse d'un buffer dans lequel stocker les donnees lues
// <-- pIDRead :			ID-IDlink du lien sur lequel il s'est finalement passe qqch (donnees lues, erreur, deconnexion)
//
// Retour :					Structure contenant les erreurs recontrees
//
// -----------------------------------------------------------------
SockError C_Sockets::Read (S_ReadList *pList, unsigned int listLength, unsigned char *pBuffer, int *pLength, int waitTime_ms, S_ReadList *pIDRead, bool dontBlockIfData)
{
	SockError er;
	unsigned int i, j, k, length;
	unsigned int idx, numSock, greatestSock, numReserved;
	unsigned int t1, t2;
	int numRead;
	int sock, idxRead;
	int tabSock [FD_SETSIZE];
	S_ReadList tabRL [FD_SETSIZE];
	int result, error;

	timeval tv;
	fd_set fdset;

	t1 = GetTime_tick ();
	idxRead = -1;
	numRead = 0;

	if (pLength == NULL || pBuffer == NULL)
	{
		er.errorCode = ERROR_INVALID_PARAM;
		return er;
	}

	//
	if (pIDRead != NULL) 
	{
		pIDRead->ID = 0;
		pIDRead->IDlink = 0;
	}


	// Construction de la liste de socket sur lesquels on veut lire des donnees
	w_mtCS.EnterCS ();
	{
		// Init
		numSock = 0;
		numReserved = 0;
		greatestSock = 0;
		FD_ZERO (&fdset);


		// On construit d'abord une liste d'ID-IDlink
		for (i = 0; i < listLength; i ++)
		{			
			// Tous les liens sur ce client/serveur ...
			if (pList [i].IDlink == 0)
			{
				// On recupere la liste
				// -> on trouve le client/serveur
				if (FindCS (pList [i].ID, &idx) == false) 
				{
					w_mtCS.LeaveCS ();
					er.errorCode = ERROR_INVALID_ID;
					return er;
				}

				// -> on demande la liste des ses connexions que l'on sauve dans tabSock []
				length = FD_SETSIZE;
				w_pTabSCP [idx]->GetLinkList ((unsigned int *) tabSock, &length);

				if (length > FD_SETSIZE)
				{
					w_mtCS.LeaveCS ();
					er.errorCode = ERROR_TOOMANY_LINK;
					return er;
				}
			}
			// Un seul lien de specifie, on le sauve dans tabSock [0]
			else
			{
				length = 1;
				tabSock [0] = pList [i].IDlink;
			}

			// On ajoute les liens a la liste en construction
			for (k = 0; k < length; k ++)
			{
				// Existe t'il deja ?
				for (j = 0; j < numSock; j ++)
					if (tabRL [j].ID == pList [i].ID && tabRL [j].IDlink == tabSock [k]) break;

				// Non ?
				if (j >= numSock)
				{
					// Plus de la place ?
					if (numSock >= FD_SETSIZE)
					{
						w_mtCS.LeaveCS ();
						er.errorCode = ERROR_TOOMANY_LINK;
						return er;
					}

					// Ajout
					tabRL [numSock].ID = pList [i].ID;
					tabRL [numSock].IDlink = tabSock [k];
					numSock ++;
				}
			}
		}
				


		// Parcourt de la liste d'ID construite et on reserve les sockets associes
		for (i = 0; i < numSock; i ++)
		{
			// on cherche le Client/serveur
			if (FindCS (tabRL [i].ID, &idx) == false) 
			{
				w_mtCS.LeaveCS ();
				er.errorCode = ERROR_INVALID_ID;
				numReserved = i;
				if (pIDRead != NULL) *pIDRead = tabRL [i];
				goto ENDREAD;
			}
			
			// Lien sur le client /serveur
			// si on ne sait pas faire la reservation on indique le lien
			// et on s'arrete la
			sock = w_pTabSCP [idx]->ReserveLink (tabRL [i].IDlink, true);
			
			if (sock == -1)
			{
				w_mtCS.LeaveCS ();
				er.errorCode = ERROR_INVALID_ID;
				numReserved = i;
				if (pIDRead != NULL) *pIDRead = tabRL [i];
				goto ENDREAD;
			}
			if (sock == -2)
			{
				w_mtCS.LeaveCS ();
				er.errorCode = ERROR_SOCKET_USED;
				numReserved = i;
				if (pIDRead != NULL) *pIDRead = tabRL [i];
				goto ENDREAD;
			}

			// Mode non bloquant
			result = Sock_SetBlockMode (sock, false);
			if (result != 0) 
			{
				w_mtCS.LeaveCS ();

				#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
					er.errorCode = ERROR_IOCTLSOCKET_FAILED;
					er.subErrorCode = WSAGetLastError ();	
				#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
					er.errorCode = ERROR_IOCTLSOCKET_FAILED;
					er.subErrorCode = errno;	
				#endif
				
				numReserved = i+1;
				goto ENDREAD;
			}

			// Ajout
			FD_SET (sock, &fdset);
			tabSock [i] = sock;
			
			if ((unsigned int) sock > greatestSock) greatestSock = sock;
		}

		// On a pu tous les reserver
		numReserved = numSock;		
	}
	w_mtCS.LeaveCS ();


	// Aucun socket de trouve
	if (numSock == 0)
	{
		er.errorCode = ERROR_INVALID_ID;
		return er;
	}
	
	//
	
	// Boucle de lecture
	do
	{
		// On tente de lire sur tous les socket
		for (i = 0; i < numSock; i ++)
		{
	      	result = recv (tabSock [i], (char*) pBuffer, *pLength - numRead, 0);
			
			if (result == SOCKET_ERROR) 
			{				
				#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
					error = WSAGetLastError ();	
				#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
					error = errno;	
				#endif
				
				if (error == WSAEWOULDBLOCK) continue;
			}

			break;
		}

		// Si on a eu des donnnes, on ne regardera plus QUE sur ce socket
		if (result > 0)
		{
			pBuffer += result;
			numRead += result;

			if (numSock > 1)
			{
				numSock = 1;
				tabSock [0] = tabSock [i];
				FD_ZERO (&fdset);
				FD_SET (tabSock [i], &fdset);
			}

			idxRead = i;
		}

		// Plus de connexion sur ce lien
		// -> on sort en mettant pLenth a -1
		// en en precisant le lien concerne
		else if (result == 0)
		{
			numRead = -1;
			idxRead = i;
			break;
		}

		// Erreur sur le socket
		// -> on sort en precisant l'erreur
		// et en precisant le lien conerne
		else if (error != WSAEWOULDBLOCK)
		{
			er.errorCode = ERROR_RECV_FAILED;
			er.subErrorCode = error;
			idxRead = i;

			break;
		}


		// on a rien recu nul part et on doit attendre
		else
		{
			t2 = GetTime_tick ();

			// Expiration du temps imparti
			if (waitTime_ms >= 0 && (unsigned int) waitTime_ms <= (t2 - t1))
			{
				break;
			}

			// Option "don't block" et donnees recues
			if (dontBlockIfData && numRead > 0)
			{
				break;
			}

			// select permet d'attendre que les sockets sprecifie soit pret
			// pour accepter un appel a <<recv>> sans bloquer ni rater
			if (waitTime_ms >= 0) 
			{
				if ((unsigned int) waitTime_ms > (t2-t1))
				{
					tv.tv_sec = (waitTime_ms  - (t2-t1) ) / 1000;
					tv.tv_usec = ( (waitTime_ms - (t2-t1))  % 1000) * 1000;
				}
				else
				{
					tv.tv_sec = 0;
					tv.tv_usec = 0;
				}
				result = select (greatestSock +1, &fdset, NULL, NULL, &tv);
			}
			else
				result = select (greatestSock +1, &fdset, NULL, NULL, NULL);

			// Le temps a expire sans que rien ne se soit produit
			if (result == 0) 
			{
				break;
			}

			// Erreur
			if (result == SOCKET_ERROR )
			{
				#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
					er.errorCode = ERROR_SELECT_FAILED;
					er.subErrorCode = WSAGetLastError ();	
				#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
					er.errorCode = ERROR_SELECT_FAILED;
					er.subErrorCode = errno;	
				#endif

				break;
			}
		}
	}
	while (numRead < (unsigned int) *pLength);

ENDREAD :

	// On precise le lien si il s'est passe qqch sur un socket
	if (idxRead >= 0)
		if (pIDRead != NULL) *pIDRead = tabRL [idxRead];

	// On libere tous les socket reserves
	w_mtCS.EnterCS ();
	{
		for (i = 0; i < numReserved; i ++)
		{
			if (FindCS (tabRL [i].ID, &idx) == false) continue;
			w_pTabSCP [idx]->ReleaseLink (tabRL [i].IDlink, true);
		}
	}
	w_mtCS.LeaveCS ();

	// On precise tout ce qu'on a lu
	*pLength = (int) numRead;

	// on renvoie l'erreur
	return er;
}

			


// ===========================================================================
// FONCTIONS PRIVEES
// ===========================================================================

// -----------------------------------------------------------------
// FINDCS
// Cherche un client/serveur en fonction de son ID
//
// -> ID			: ID du client / serveur
//
// <- *pIdx			: Indice dans le tableau interne 
//
// Retour			: Succes / Echec de la recherche
// -----------------------------------------------------------------
bool C_Sockets::FindCS (unsigned int ID, unsigned int *pIdx)
{
	unsigned int i;

	for (i = 0; i <w_maxCS; i ++)
		if (w_pTabSCP [i] != NULL)
			if (w_pTabSCP [i]->ID == ID) break;

	if (i >= w_maxCS) return false;
	
	if (pIdx != NULL) *pIdx = i;
	return true;
}


// -----------------------------------------------------------------
// Rend un socket bloquant ou non
// -----------------------------------------------------------------
int inline Sock_SetBlockMode (int sock, bool blocking)
{
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)	
	
	// Mode non bloquant
	int result;
	unsigned long arg;
	
	if (blocking == true) arg = 0;
	else arg = 1;
	
	result = ioctlsocket (sock, FIONBIO, &arg); 
	return result;
	
#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

	int flags;
	int r;
	
	flags = fcntl (sock, F_GETFL);
	
	if (blocking == true)
		r = fcntl (sock, F_SETFL, flags & ~O_NONBLOCK);	
	else
		r = fcntl (sock, F_SETFL, flags | O_NONBLOCK);	
		
	return r;

#endif
}


// ===========================================================================
//
// C L A S S E   C _ S C P
//
// ===========================================================================


// ===========================================================================
// FONCTIONS PUBLIQUES
// ===========================================================================

// -----------------------------------------------------------------
// Constructeur / destructeur
// -----------------------------------------------------------------

C_SCP::C_SCP (unsigned int maxLink)
{
	w_listenSock = -1;
	w_mode = M_FREE;
	w_lastID = 0;
	w_quit = false;


	if (maxLink == 0) maxLink = 1;

	w_pTabSockLink = new int [maxLink];
	w_pTabLinkID = new unsigned int [maxLink];
	w_pTabUsedForRead = new bool [maxLink];
	w_pTabUsedForWrite = new bool [maxLink];
	w_maxLink = maxLink;
	
	for (unsigned int i = 0; i < maxLink; i ++)
	{
		w_pTabSockLink [i] = -1;
		w_pTabLinkID [i] = 0;
		w_pTabUsedForWrite [i] = false;
		w_pTabUsedForRead [i] = false;
	}
}



C_SCP::~C_SCP ()
{
	// On previent les taches qu'il faut sortir des fonctions ou elles
	// peuvent etre en attente
	w_quit = true;

	// On ferme tout -> tous les threads en attente sur les sockets vont sortir des fonctions
	w_mtCS.EnterCS ();
	{
		closesocket (w_listenSock);
		for (unsigned int i = 0; i < w_maxLink ; i++)
			if (w_pTabSockLink [i] >= 0) closesocket (w_pTabSockLink [i]);
	}
	w_mtCS.LeaveCS ();

	// On acquiert le verrour pour etre sur que tout le monde soit sorti
	w_mtInternal.Enter(-1);
	
	delete [] w_pTabSockLink;
	delete [] w_pTabLinkID;
}


// -----------------------------------------------------------------
// LISTEN
// Active ou non l'ecoute sur un socket 
//
// -> state					: Ecoute active ou non
// -> maxWaiting			: si <<state=true>>, nombre maximal de connection en attente d'acceptation
// -> port					: si <<state=true>>, port sur lequel realiser l'ecoute
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------

SockError C_SCP::Listen (bool state, unsigned int maxWaiting, unsigned int port)
{
	SockError error;
	int listenSock;

	if (w_mode == M_CLIENT || w_quit)
	{
		error.errorCode = ERROR_NOT_SERVER;
		return error;
	}


	// On active l'ecoute
	if (state == true)
	{
		if (w_listenSock >= 0) 
		{
			error.errorCode = ERROR_LISTEN_ACTIVATED;
			return error;
		}

		struct sockaddr_in sa;
		struct hostent *hp;
		char name [400 +1];
		int result;

		memset (&sa, 0, sizeof (sockaddr_in));


		// info sur la machine ou on se trouve
		int r = gethostname (name, 400);
		
		if (r != 0) 
		{
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				error.errorCode = ERROR_GETHOSTNAME_FAILED;
				error.subErrorCode = WSAGetLastError ();	
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				error.errorCode = ERROR_GETHOSTNAME_FAILED;
				error.subErrorCode = errno;	
			#endif
				
			return error;
		}

		hp = gethostbyname (name);
		if (hp == NULL)
		{
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				error.errorCode = ERROR_GETHOSTBYNAME_FAILED;
				error.subErrorCode = WSAGetLastError ();	
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				error.errorCode = ERROR_GETHOSTBYNAME_FAILED;
				error.subErrorCode = errno;	
			#endif
			
			return error;
		}


		// Parametres de la connexion
		sa.sin_family = hp->h_addrtype;
		sa.sin_port = htons (port);


		// creation du socket d'ecoute du type adequat
		listenSock = socket (AF_INET, SOCK_STREAM, 0);
		
		if (listenSock == INVALID_SOCKET) 
		{			
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				error.errorCode = ERROR_SOCKET_FAILED;
				error.subErrorCode = WSAGetLastError ();	
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				error.errorCode = ERROR_SOCKET_FAILED;
				error.subErrorCode = errno;	
			#endif
			
			return error;
		}


		// liaison entre le socket et les parametres
		result = bind (listenSock, (struct sockaddr *) &sa, sizeof (struct sockaddr_in));

		if (result == SOCKET_ERROR)
		{
			
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				error.errorCode = ERROR_BIND_FAILED;
				error.subErrorCode = WSAGetLastError ();	
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				error.errorCode = ERROR_BIND_FAILED;
				error.subErrorCode = errno;	
			#endif

			closesocket (listenSock);
			return error;
		}


		// On SOCKence l'ecoute
		result = listen (listenSock, maxWaiting);

		if (result == SOCKET_ERROR)
		{

			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				error.errorCode = ERROR_LISTEN_FAILED;
				error.subErrorCode = WSAGetLastError ();	
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
				error.errorCode = ERROR_LISTEN_FAILED;
				error.subErrorCode = errno;	
			#endif

			closesocket (listenSock);
			return error;
		}


		// OK, memorisation
		w_mtCS.EnterCS ();
		{
			if (w_mode == M_CLIENT)
			{
				error.errorCode = ERROR_NOT_SERVER;
				closesocket (listenSock);
			}

			else if (w_listenSock >= 0) 
			{
				error.errorCode = ERROR_LISTEN_ACTIVATED;
				closesocket (listenSock);
			}
			else
			{
				w_listenSock = listenSock;
				w_mode = M_SERVER;		
			}
		}
		w_mtCS.LeaveCS ();
		return error;
	}




	// On l'arrete
	else
	{
		w_mtCS.EnterCS ();
		{
			if (w_listenSock >= 0) closesocket (w_listenSock);
			w_listenSock = -1;
		}
		w_mtCS.LeaveCS ();
		
		return error;
	}

}


// -----------------------------------------------------------------
// ACCEPT
// Permet d'autoriser une connexion entrante (si listen est actif)
//
// -> waitTime_ms			: Temps d'attente maximal en ms
//
// <- pIDLink				: ID du lien nouvellement cree (ou 0 sinon)
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------

SockError C_SCP::Accept (int waitTime_ms, unsigned int *pIDLink)
{
	SockError er;
	sockaddr addr;
	int r;
	int newSock;
	unsigned int i, t1, t2;
	timeval tv;
	fd_set fdset;

	#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	int addrlen;
	#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
	socklen_t addrlen;
	#endif

	if (pIDLink != NULL) *pIDLink = 0;
	t1 = GetTime_tick ();


	// On ne peut pas etre en mode client ni avoir le drapeau <<w_quit>> active
	if (w_mode == M_CLIENT || w_quit)
	{
		er.errorCode = ERROR_NOT_SERVER;
		return er;
	}


	// Section critique
	if (w_mtInternal.Enter(waitTime_ms) == false)
	{
		er.errorCode = ERROR_THREAD;
		return er;
	}


	// Il faut que le socket d'ecoute soit cree
	if (w_listenSock < 0) 
	{
		er.errorCode = ERROR_NOT_LISTENING;
		
		w_mtInternal.Leave ();
		return er;
	}


	// On verifie qu'il y a de la place
	for (i = 0; i < w_maxLink; i ++)
		if (w_pTabSockLink [i] < 0) break;

	if (i >= w_maxLink)
	{
		er.errorCode = ERROR_MAXLINK_REACHED;
		
		w_mtInternal.Leave ();
		return er;
	}


	// Mode non bloquant
	r = Sock_SetBlockMode (w_listenSock, false);
	
	if (r != 0) 
	{
		
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			er.errorCode = ERROR_IOCTLSOCKET_FAILED;
			er.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			er.errorCode = ERROR_IOCTLSOCKET_FAILED;
			er.subErrorCode = errno;	
		#endif

		w_mtInternal.Leave ();
		return er;
	}


	// select permet d'attendre que le socket sprecifie soit pret
	// pour accepter un appel a <<accept>> sans bloquer ni rater
	FD_ZERO (&fdset);
	FD_SET (w_listenSock, &fdset);
	t2 = GetTime_tick ();

	if (waitTime_ms >= 0) 
	{
		if ((unsigned int) waitTime_ms > (t2-t1))
		{
			tv.tv_sec = (waitTime_ms  - (t2-t1) ) / 1000;
			tv.tv_usec = ( (waitTime_ms - (t2-t1))  % 1000) * 1000;
		}
		else
		{
			tv.tv_sec = 0;
			tv.tv_usec = 0;
		}
		r = select (w_listenSock +1, &fdset, NULL, NULL, &tv);
	}
	else
		r = select (w_listenSock +1, &fdset, NULL, NULL, NULL);


	// Le temps a expire
	if (r == 0) 
	{
		if (pIDLink != NULL) *pIDLink = 0;

		w_mtInternal.Leave ();
		return er;
	}
	// Erreur
	if (r == SOCKET_ERROR )
	{
		
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			er.errorCode = ERROR_SELECT_FAILED;
			er.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			er.errorCode = ERROR_SELECT_FAILED;
			er.subErrorCode = errno;	
		#endif

		w_mtInternal.Leave ();
		return er;
	}


	// tentative d'acceptation
	addrlen = sizeof (addr);
	newSock = accept (w_listenSock, &addr, &addrlen);

	if (newSock == INVALID_SOCKET)
	{

		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			er.errorCode = ERROR_ACCEPT_FAILED;
			er.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			er.errorCode = ERROR_ACCEPT_FAILED;
			er.subErrorCode = errno;	
		#endif

		w_mtInternal.Leave ();
		return er;
	}


	// Enregistrement de la nouvelle connexion		
	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxLink; i ++)
			if (w_pTabSockLink [i] < 0) break;


		if (w_mode == M_CLIENT)
		{	
			er.errorCode = ERROR_NOT_SERVER;
			closesocket (newSock);
		}
		else if (i >= w_maxLink)
		{
			er.errorCode = ERROR_MAXLINK_REACHED;
			closesocket (newSock);
		}
		else
		{
			w_pTabSockLink [i] = newSock;
			w_pTabUsedForRead [i] = false;
			w_pTabUsedForWrite [i] = false;
			w_pTabLinkID [i] = ++w_lastID;

			if (pIDLink != NULL) *pIDLink = w_pTabLinkID [i];
			w_mode = M_SERVER;		
		}
	}
	w_mtCS.LeaveCS ();

	
	// Section critique
	w_mtInternal.Leave ();

	return er;
}



// -----------------------------------------------------------------
// CONNECT
// Permet de se connecter a un serveur
//
// -> waitTime			: Temps maximal d'attente pour se connecter (ms)
// -> addr				: Adresse du serveur
// -> port				: Numero de port
//
// <- pIDLink			: ID du lien cree si la connection reussi (0 sinon)
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_SCP::Connect (int waitTime, char* addr, unsigned int port, unsigned int *pIDLink)
{
	SockError error;
	struct sockaddr_in sa;
	struct hostent *hp;
	int result;
	int sock;
	unsigned int t1, t2;


	t1 = GetTime_tick ();
	if (pIDLink != NULL) *pIDLink = 0;

	
	// On ne peut pas etre en mode serveur ou avoir le drapeau <<quit>> active
	if (w_mode == M_SERVER || w_quit)
	{
		error.errorCode = ERROR_NOT_CLIENT;
		return error;
	}


	// Section critique
	if (w_mtInternal.Enter(waitTime) == false)
	{
		error.errorCode = ERROR_THREAD;
		return error;
	}


	// On verifie qu'il y a de la place
	if (w_pTabSockLink [0] >= 0)
	{
		error.errorCode = ERROR_MAXLINK_REACHED;

		w_mtInternal.Leave();
		return error;
	}



	// hote de la connexion
	hp = gethostbyname (addr);
	if (hp == NULL)
	{
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			error.errorCode = ERROR_GETHOSTBYNAME_FAILED;
			error.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			error.errorCode = ERROR_GETHOSTBYNAME_FAILED;
			error.subErrorCode = errno;	
		#endif

		w_mtInternal.Leave();
		return error;
	}

	
	// Parametres de la connexion
	memset (&sa, 0, sizeof (sockaddr_in));

	memcpy ((char*) &sa.sin_addr, hp->h_addr, hp->h_length);
	sa.sin_family = hp->h_addrtype;
	sa.sin_port = htons (port);


	// creation du socket du type adequat
	sock = socket (AF_INET, SOCK_STREAM, 0);
	
	if (sock == INVALID_SOCKET) 
	{
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			error.errorCode = ERROR_SOCKET_FAILED;
			error.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			error.errorCode = ERROR_SOCKET_FAILED;
			error.subErrorCode = errno;	
		#endif

		w_mtInternal.Leave();
		return error;
	}


	// Mode bloquant
	result = Sock_SetBlockMode (sock, true);
	if (result != 0) 
	{
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
			error.errorCode = ERROR_IOCTLSOCKET_FAILED;
			error.subErrorCode = WSAGetLastError ();	
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			error.errorCode = ERROR_IOCTLSOCKET_FAILED;
			error.subErrorCode = errno;	
		#endif
		

		w_mtInternal.Leave();
		return error;
	}


	// Connexion (essai toutes les 100 ms)
	do
	{
		result = connect (sock, (struct sockaddr*) &sa, sizeof (sa));

		if (result == SOCKET_ERROR)
		{
			t2 = GetTime_tick ();

			if (waitTime >= 0 && (unsigned int) waitTime <= (t2 - t1))
			{
				
				#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
					error.errorCode = ERROR_CONNECT_FAILED;
					error.subErrorCode = WSAGetLastError ();	
				#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
					error.errorCode = ERROR_CONNECT_FAILED;
					error.subErrorCode = errno;	
				#endif
		
				closesocket (sock);
		
				w_mtInternal.Leave();
				return error;
			}
		}
		else break;

		if (w_quit) return error;
		
		#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)	
			Sleep (100);
		#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			usleep (100000);
		#endif
	}
	while (true);



	// On memorise le lien	
	w_mtCS.EnterCS ();
	{
		if (w_mode == M_SERVER)		
		{	
			error.errorCode = ERROR_NOT_CLIENT;
			closesocket (sock);
		}
		else if (w_pTabSockLink [0] >= 0)
		{
			error.errorCode = ERROR_MAXLINK_REACHED;
			closesocket (sock);
		}
		else
		{
			w_pTabSockLink [0] = sock;
			w_pTabUsedForRead [0] = false;
			w_pTabUsedForWrite [0] = false;
			w_pTabLinkID [0] = ++w_lastID;

			if (pIDLink != NULL) *pIDLink = w_pTabLinkID [0];
			w_mode = M_CLIENT;	
		}
	}
	w_mtCS.LeaveCS ();



	// Section critique
	w_mtInternal.Leave();


	return error;
}


// -----------------------------------------------------------------
// DISCONNECT
// Permet de se fermer un lien particulier ou tous les liens
//
// -> IDLink			: ID du lien a fermer (0 : on ferme tous les sockets et on repasse en M_FREE)
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------

SockError C_SCP::Disconnect (unsigned int IDLink, int waitTIme_ms)
{
	unsigned int i;
	SockError er;

	// On ferme tout
	if (IDLink == 0)
	{
		// On debloque tous les threads pour qu'ils quittent les fonctions (listen, accept, connect)
		w_quit = true;
		if (w_listenSock >= 0) closesocket (w_listenSock);

		if (w_mtInternal.Enter (waitTIme_ms) == false)
		{
			er.errorCode = ERROR_THREAD;
			w_quit = false;
			return er;
		}

		w_mtCS.EnterCS ();
		{
			for (i = 0; i < w_maxLink; i ++)
			{
				if (w_pTabSockLink [i] >= 0)
				{
					closesocket (w_pTabSockLink [i]);
					w_pTabSockLink [i] = -1;
					w_pTabLinkID [i] = 0;
				}
			}			

			w_mode = M_FREE;	
		}

		w_quit = false;

		w_mtCS.LeaveCS ();
		w_mtInternal.Leave ();
	}


	// Fermeture d'un lien determine
	else
	{
		w_mtCS.EnterCS ();
		{
			for (i = 0; i < w_maxLink; i ++)
				if (w_pTabLinkID [i] == IDLink) break;

			
			if (i >= w_maxLink) er.errorCode = ERROR_INVALID_ID;
			else
			{
				closesocket (w_pTabSockLink [i]);
				w_pTabSockLink [i] = -1;
				w_pTabLinkID [i] = 0;
			}
		}
		w_mtCS.LeaveCS ();
	}

	return er;
}



// -----------------------------------------------------------------
// GETLINKINFO
// Permet d'obtenir les informations concerant une liaison dont on passe l'ID
//
// -> IDLink			: ID du lien dont on veut les infos
// -> addrLength		: taille du buffer pointe par <<addr>>
//
// <- addr				: buffer dans lequel ecrire l'adresse la machine connectee
// <- pPort				: numero du port sur lequel a lieu la connexion
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SockError C_SCP::GetLinkInfo (unsigned int IDLink, char* addr, unsigned int addrLength, unsigned int *pPort)
{
	struct sockaddr_in sa;
	int r, idx;
	unsigned int i;
	SockError er;
	
	#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
	int length;
	#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
	socklen_t length;
	#endif

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxLink; i ++)
			if (w_pTabLinkID [i] == IDLink) break;

		
		if (i >= w_maxLink) 
		{
			w_mtCS.LeaveCS ();

			er.errorCode = ERROR_INVALID_ID;
			return er;
		}


		length = sizeof (sa);
		r = getsockname (w_pTabSockLink [i], (sockaddr*) &sa, &length);

		if (r == SOCKET_ERROR)
		{
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)		
				
				er.errorCode = ERROR_GETSOCKNAME_FAILED;
				er.subErrorCode = WSAGetLastError ();	

			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			
				er.errorCode = ERROR_GETSOCKNAME_FAILED;
				er.subErrorCode = errno;	

			#endif
			
		}
		else
		{
			if (pPort != NULL) *pPort = sa.sin_port;
			idx = 0;
			
			#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
			
			idx += _snprintf (addr, addrLength, "%hd.", sa.sin_addr.S_un.S_un_b.s_b1);
			idx += _snprintf (addr +idx, addrLength -idx, "%hd.", sa.sin_addr.S_un.S_un_b.s_b2);
			idx += _snprintf (addr +idx, addrLength -idx, "%hd.", sa.sin_addr.S_un.S_un_b.s_b3);
			idx += _snprintf (addr +idx, addrLength -idx, "%hd", sa.sin_addr.S_un.S_un_b.s_b4);
			
			#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)
			
			strncpy (addr, inet_ntoa (sa.sin_addr), addrLength);
			
			#endif
		}
	}
	w_mtCS.LeaveCS ();

	return er;
}



// -----------------------------------------------------------------
// GETLINKLIST
// Renvoie la liste d'ID de tous les liens existant.
//
// <-- pBufferID		: Adresse du buffer ou ecrire les ID
//
// <-> pLength			: Doit contenir au depart la taille de <<pBufferID>>
//						Apres l'appel il contient le nombre d'ID existant. Tous ne sont
//						toutefois peut etre pas copie dans pBufferID (si trop petit)
//
// -----------------------------------------------------------------
void C_SCP::GetLinkList (unsigned int *pBufferID, unsigned int *pLength)
{
	unsigned int i, count;

	if (pBufferID == NULL || pLength == NULL) return;
	count = 0;

	for (i = 0; i < w_maxLink; i ++)
	{
		if (w_pTabSockLink [i] < 0) continue;

		if (count < *pLength) pBufferID [count] = w_pTabLinkID [i];
		count ++;
	}

	*pLength = count;
}




// -----------------------------------------------------------------
// RESERVELINK
// Permet d'obtenir et de reserver un socket en donnant l'ID du lien
//
// -> IDLink			: ID du lien dont on veut le socket associe
// -> modeReading		: true pour reservation en lecture, false pour l'ecriture
///
// Retour				: socket ou -1 en si l'ID n'a pas ete trouve ou -2 si deja reserve
// -----------------------------------------------------------------
int C_SCP::ReserveLink (unsigned int IDlink, bool modeReading)
{
	int sock;
	unsigned int i;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxLink; i ++)
			if (w_pTabLinkID [i] == IDlink) break;

		if (i >= w_maxLink) sock = -1;
		else 
		{
			sock = w_pTabSockLink [i];

			if (modeReading) 
			{
				if (w_pTabUsedForRead [i]) sock = -2;
				else w_pTabUsedForRead [i] = true;
			}
			else
			{
				if (w_pTabUsedForWrite [i]) sock = -2;
				else w_pTabUsedForWrite [i] = true;
			}
		}
	}
	w_mtCS.LeaveCS ();

	return sock;
}



// -----------------------------------------------------------------
// RELEASELINK
// Permet de liberer un lien
//
// -> IDLink			: ID du lien qu'on veut restituer
// -> modeReading		: true pour reservation en lecture, false pour l'ecriture
///
// Retour				: True = success, false = ID inconnu
// -----------------------------------------------------------------
bool C_SCP::ReleaseLink (unsigned int IDlink, bool modeReading)
{
	unsigned int i;
	bool r;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxLink; i ++)
			if (w_pTabLinkID [i] == IDlink) break;

		if (i >= w_maxLink) r = false;
		else 
		{
			if (modeReading) w_pTabUsedForRead [i] = false;
			else w_pTabUsedForWrite [i] = false;

			r = true;
		}

	}
	w_mtCS.LeaveCS ();

	return r;
}

// -----------------------------------------------------------------
// GETSOCKETID
// Permet d'obtenir l'ID d'un socket
//
// -> socket			: socket dont on veut l'ID
///
// Retour				: ID ou 0 si socket non trouve
// -----------------------------------------------------------------
unsigned int C_SCP::GetSocketID (int socket)
{
	unsigned int i, ID;

	if (socket < 0) return 0;

	w_mtCS.EnterCS ();
	{
		for (i = 0; i < w_maxLink; i ++)
			if (w_pTabSockLink [i] == socket) break;

		if (i >= w_maxLink) ID = 0;
		else ID = w_pTabLinkID [i];
	}
	w_mtCS.LeaveCS ();

	return ID;
}
