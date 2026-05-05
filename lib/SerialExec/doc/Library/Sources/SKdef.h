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


#ifndef SKDEF_H
#define SKDEF_H


// ========================================================================
// I N C L U D E S
// ========================================================================

#include "LIBsock.h"


#if (SOCK_CONTEXT == SOCK_CTX_LINUX)

#endif

#if (SOCK_CONTEXT == SOCK_CTX_WIN32NT)

#endif


//=================================================================
// D E F I N E
//=================================================================

// ----------------------------------------------------------------------------------------------------------
// Codes d'erreurs
// ----------------------------------------------------------------------------------------------------------

#define ERROR_OK						0
#define ERROR_LISTEN_ACTIVATED			1000
#define ERROR_LISTEN_FAILED				1001
#define ERROR_GETHOSTNAME_FAILED		1002
#define ERROR_SOCKET_FAILED				1003
#define ERROR_BIND_FAILED				1004
#define ERROR_NOT_SERVER				1005
#define ERROR_NOT_CLIENT				1006
#define ERROR_GETHOSTBYNAME_FAILED		1007
#define ERROR_IOCTLSOCKET_FAILED		1008
#define ERROR_ACCEPT_FAILED				1009
#define ERROR_SELECT_FAILED				1010
#define ERROR_MAXLINK_REACHED			1011
#define ERROR_NOT_LISTENING				1012
#define ERROR_CONNECT_FAILED			1013
#define ERROR_THREAD					1014
#define ERROR_INVALID_ID				1015
#define ERROR_GETSOCKNAME_FAILED		1016

#define ERROR_MAXCLIENTSERVER_REACHED	2000
#define ERROR_SEND_FAILED				2001
#define ERROR_TOOMANY_LINK				2002
#define ERROR_RECV_FAILED				2003
#define ERROR_SOCKET_USED				2004
#define ERROR_INVALID_PARAM				2005

#define ERRSTR_LISTEN_ACTIVATED			"Le socket est deja en ecoute"
#define ERRSTR_LISTEN_FAILED			"L'appel de la fonction <<listen>> a echoue"
#define ERRSTR_GETHOSTNAME_FAILED		"L'appel de la fonction <<geshostname>> a echoue"
#define ERRSTR_SOCKET_FAILED			"L'appel de la fonction <<socket>> a echoue"
#define ERRSTR_BIND_FAILED				"L'appel de la fonction <<bind>> a echoue"
#define ERRSTR_NOT_SERVER				"Vous devez etre en mode Serveur pour appeler cette fonction"
#define ERRSTR_NOT_CLIENT				"Vous devez etre en mode Client pour appeler cette fonction"
#define ERRSTR_GETHOSTBYNAME_FAILED		"L'appel de la fonction <<geshostbyname>> a echoue"
#define ERRSTR_IOCTLSOCKET_FAILED		"L'appel de la fonction <<ioctlsocket>> a echoue"
#define ERRSTR_ACCEPT_FAILED			"L'appel de la fonction <<accept>> a echoue"
#define ERRSTR_SELECT_FAILED			"L'appel de la fonction <<select>> a echoue"
#define ERRSTR_MAXLINK_REACHED			"Le nombre maximum de connexion est atteint"
#define ERRSTR_NOT_LISTENING			"Le socket n'est pas en ecoute de connexions"
#define ERRSTR_CONNECT_FAILED			"L'appel de la fonction <<connect>> a echoue"
#define ERRSTR_THREAD					"La fonction est bloquee par l'execution d'un autre Thread"
#define ERRSTR_INVALID_ID				"ID du lien invalide"
#define ERRSTR_GETSOCKNAME_FAILED		"L'appel de la fonction <<getsockname>> a echoue"

#define ERRSTR_MAXCLIENTSERVER_REACHED	"Le nombre maximum de clients/serveurs est atteint"
#define ERRSTR_SEND_FAILED				"L'appel de la fonction <<send>> a echoue"
#define ERRSTR_TOOMANY_LINK				"Trop de lien en ecoute en meme temps"
#define ERRSTR_RECV_FAILED				"L'appel de la fonction <<recv>> a echoue"
#define ERRSTR_SOCKET_USED				"Le socket est deja en cours d'utilisation"
#define ERRSTR_INVALID_PARAM			"Les parametres ne sont pas valides"


// ========================================================================
// S T R U C T U R E S
// ========================================================================

struct S_ReadList
{
	unsigned int ID;
	unsigned int IDlink;
};


// ========================================================================
// P R O T O T Y P E S   F O N C T I O N S   E X P O R T E E S
// ========================================================================

SOCK_EXTERN_C LIBSOCK_API const char* SK_GetVersion ();

SOCK_EXTERN_C LIBSOCK_API SockError_C SK_NewServer (unsigned int maxLink, unsigned int *pID);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_NewClient (unsigned int *pID);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_DeleteCS (unsigned int ID);

SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Listen (unsigned int ID, bool state, unsigned int maxWaiting, unsigned int port);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Accept (unsigned int ID, int waitTime, unsigned int *pIDLink);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Connect (unsigned int ID, int waitTime, char* addr, unsigned int port, unsigned int *pIDLink);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Disconnect (unsigned int ID, unsigned int IDLink);

SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Write (unsigned int ID, unsigned int IDlink, unsigned char *pData, int *pLength, int waitTime_ms);
SOCK_EXTERN_C LIBSOCK_API SockError_C SK_Read (S_ReadList *pList, unsigned int listLength, unsigned char *pBuffer, int *pLength, int waitTime_ms, S_ReadList *pIDRead, bool dontBlockIfData = false);

#endif
