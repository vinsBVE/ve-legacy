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


// ===========================================================================
//
// I N C L U D E S
//
// ===========================================================================

#include "SK.h"


// ===========================================================================
//
// D E F I N E S
//
// ===========================================================================

#define MAX_CLIENT_SERVEUR		20

// ===========================================================================
//
// G L O B A L
//
// ===========================================================================

class SK_Global 
{
public:
	SK_Global ();
	~SK_Global ();
};

static SK_Global global;
static C_Sockets sockets (MAX_CLIENT_SERVEUR);

SockError_C SK_TranslateError (SockError);


// ===========================================================================
//
// F O N C T I O N S
//
// ===========================================================================

// ------------------------------------------------------------------
// SK_GETVERSION
// ------------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API const char* SK_GetVersion ()
{
	return SK_VERSION;
}




// ------------------------------------------------------------------
// SK_NEWSERVER
// Cree un nouveau serveur
//
// -> maxLink				: Nombre maximum de connexions que le serveur pourra gerer
//
// <- pID					: ID du serveur nouvellement cree
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_NewServer (unsigned int maxLink, unsigned int *pID)
{
	SockError er;
	
	er = sockets.NewServer (maxLink, pID);
	return SK_TranslateError (er);
}


// ------------------------------------------------------------------
// SK_NEWCLIENT
// Cree un nouveau client
//
// <- pID					: ID du client nouvellement cree
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_NewClient (unsigned int *pID)
{
	SockError er;
	
	er = sockets.NewClient (pID);
	return SK_TranslateError (er);
}


// -----------------------------------------------------------------
// DELETECS
// Destruction d'un Client/Serveur
//
// -> ID					: ID du client/Serveur a detruire
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_DeleteCS (unsigned int ID)
{
	SockError er;
	
	er = sockets.DeleteCS (ID);
	return SK_TranslateError (er);
}


// ------------------------------------------------------------------
// SK_LISTEN
// Active ou non l'ecoute sur un socket serveur
//
// -> ID					: ID du serveur sur lequel faire le listen
// -> state					: Ecoute active ou non
// -> maxWaiting			: si <<state=true>>, nombre maximal de connection en attente d'acceptation
// -> port					: si <<state=true>>, port sur lequel realiser l'ecoute
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Listen (unsigned int ID, bool state, unsigned int maxWaiting, unsigned int port)
{
	SockError er;
	
	er = sockets.Listen (ID, state, maxWaiting, port);
	return SK_TranslateError (er);
}



// ------------------------------------------------------------------
// SK_ACCEPT
// Permet d'autoriser une connexion entrante (si listen est actif)
//
// -> ID					: ID du serveur sur lequel faire le accept
// -> waitTime_ms			: Temps d'attente maximal en ms
//
// <- pIDLink				: ID du lien nouvellement cree (ou 0 sinon)
//
// Retrour					: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Accept (unsigned int ID, int waitTime, unsigned int *pIDLink)
{
	SockError er;
	
	er = sockets.Accept (ID, waitTime, pIDLink);
	return SK_TranslateError (er);
}


// ------------------------------------------------------------------
// SK_CONNECT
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
// ------------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Connect (unsigned int ID, int waitTime, char* addr, unsigned int port, unsigned int *pIDLink)
{
	SockError er;
	
	er = sockets.Connect (ID, waitTime, addr, port, pIDLink);
	return SK_TranslateError (er);
}



// ------------------------------------------------------------------
// SK_DISCONNECT
// Permet de se fermer un lien particulier ou tous les liens
//
// -> ID				: ID du client / serveur sur lequel faire la deconnexion
// -> IDLink			: ID du lien a fermer 
//
// Retour				: Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Disconnect (unsigned int ID, unsigned int IDLink)
{
	SockError er;

    er = sockets.Disconnect (ID, IDLink);	
	return SK_TranslateError (er);
}




// ------------------------------------------------------------------
// SK_WRITE
// Ecriture de donnees sur un lien
//
// -> ID :					ID du client/serveur concerne
// -> IDlink :				ID du lien sur le client/serveur sur lequel ecrire
// -> pData :				Adresse des donnees a ecrire
// -> waitTime_ms :			Timeout pour l'ecriture des donnees (-1 = infini)
//
// <-> pLength :			Doit contenir initialement le nombre d'octets a envoyer. Apres l'appel il contient
//							le nombre d'octets reellement envoyes
//
// Retour :					Structure contenant les erreurs recontrees
// -----------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Write (unsigned int ID, unsigned int IDlink, unsigned char *pData, int *pLength, int waitTime_ms)
{
	SockError er;
	
	er = sockets.Write (ID, IDlink, pData, pLength, waitTime_ms);	
	return SK_TranslateError (er);
}



// ------------------------------------------------------------------
// SK_READ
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
// ------------------------------------------------------------------
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Read (S_ReadList *pList, unsigned int listLength, unsigned char *pBuffer, int *pLength, int waitTime_ms, S_ReadList *pIDRead, bool dontBlockIfData)
{
	SockError er;
	
	er = sockets.Read  (pList, listLength, pBuffer, pLength, waitTime_ms, pIDRead, dontBlockIfData);
	return SK_TranslateError (er);
}






// ============================================================================
// PRIVE
// ============================================================================

// ------------------------------------------------------------------
// Traduction et conversion des erreurs
// ------------------------------------------------------------------
SockError_C SK_TranslateError (SockError er)
{
	SockError_C erC;

	memset (&erC, 0, sizeof (erC));
	erC.errorCode = er.errorCode;
	erC.subErrorCode = er.subErrorCode;

	switch (erC.errorCode)
	{
		case ERROR_OK :							erC.errorStr = NULL;							break;
		case ERROR_LISTEN_ACTIVATED :			erC.errorStr = ERRSTR_LISTEN_ACTIVATED;			break;
		case ERROR_LISTEN_FAILED :				erC.errorStr = ERRSTR_LISTEN_FAILED;			break;
		case ERROR_GETHOSTNAME_FAILED :			erC.errorStr = ERRSTR_GETHOSTNAME_FAILED;		break;
		case ERROR_SOCKET_FAILED :				erC.errorStr = ERRSTR_SOCKET_FAILED;			break;
		case ERROR_BIND_FAILED :				erC.errorStr = ERRSTR_BIND_FAILED;				break;
		case ERROR_NOT_SERVER :					erC.errorStr = ERRSTR_NOT_SERVER;				break;
		case ERROR_NOT_CLIENT :					erC.errorStr = ERRSTR_NOT_CLIENT;				break;
		case ERROR_GETHOSTBYNAME_FAILED :		erC.errorStr = ERRSTR_GETHOSTBYNAME_FAILED;		break;

		case ERROR_IOCTLSOCKET_FAILED :			erC.errorStr = ERRSTR_IOCTLSOCKET_FAILED;		break;
		case ERROR_ACCEPT_FAILED :				erC.errorStr = ERRSTR_ACCEPT_FAILED;			break;
		case ERROR_SELECT_FAILED :				erC.errorStr = ERRSTR_SELECT_FAILED;			break;
		case ERROR_MAXLINK_REACHED :			erC.errorStr = ERRSTR_MAXLINK_REACHED;			break;
		case ERROR_NOT_LISTENING :				erC.errorStr = ERRSTR_NOT_LISTENING;			break;
		case ERROR_CONNECT_FAILED :				erC.errorStr = ERRSTR_CONNECT_FAILED;			break;
		case ERROR_THREAD :						erC.errorStr = ERRSTR_THREAD;					break;
		case ERROR_INVALID_ID :					erC.errorStr = ERRSTR_INVALID_ID;				break;
		case ERROR_GETSOCKNAME_FAILED :			erC.errorStr = ERRSTR_GETSOCKNAME_FAILED;		break;
		
		case ERROR_MAXCLIENTSERVER_REACHED :	erC.errorStr = ERRSTR_MAXCLIENTSERVER_REACHED;	break;
		case ERROR_SEND_FAILED :				erC.errorStr = ERRSTR_SEND_FAILED;				break;
		case ERROR_TOOMANY_LINK :				erC.errorStr = ERRSTR_TOOMANY_LINK;				break;
		case ERROR_RECV_FAILED :				erC.errorStr = ERRSTR_RECV_FAILED;				break;
		case ERROR_SOCKET_USED :				erC.errorStr = ERRSTR_SOCKET_USED;				break;
		case ERROR_INVALID_PARAM :				erC.errorStr = ERRSTR_INVALID_PARAM;			break;

	}

	if (erC.subErrorCode != 0)
	{
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)
		FormatMessage(
			FORMAT_MESSAGE_FROM_SYSTEM,
			NULL,
			er.subErrorCode,
			MAKELANGID(LANG_NEUTRAL, SUBLANG_DEFAULT),
			erC.subErrorStr,
			sizeof (erC.subErrorStr), NULL );

#elif (SOCK_CONTEXT == SOCK_CTX_LINUX)

		strncpy (erC.subErrorStr, strerror(erC.subErrorCode), sizeof (erC.subErrorStr) );
		erC.subErrorStr [sizeof (erC.subErrorStr) -1] = 0;

#endif
	}

	return erC;
}






// ------------------------------------------------------------------
// A l'initialisation de la librairie
// ------------------------------------------------------------------
SK_Global::SK_Global ()
{
#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)	

	WORD wVersionRequested;
	WSADATA wsaData;
	
	wVersionRequested = MAKEWORD( 2, 2 ); 
	WSAStartup( wVersionRequested, &wsaData );
	
#endif
}



// ------------------------------------------------------------------
// A la destruction de la librairie
// ------------------------------------------------------------------
SK_Global::~SK_Global ()
{

#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

	WSACleanup ();
	
#endif
}
