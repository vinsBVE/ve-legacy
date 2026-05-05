// *********************************************************************************
//
// Copyright 2006, 2007 Jean-Sébastien Gonsette (jsg@quantic-storm.com)
//
// *********************************************************************************
// This file is part of libSock test application.
//
// this code is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
// *********************************************************************************


#include "application.h"

#include "Iris/IrisInterface.h"
#include "libSock/SKdef.h"


// ===================================================================
// PRAGMA
// libIris est la librairie à utiliser pour se connecter à Iris-Logging et logger des messages
// libSock est la librairie de sockets testée
// ===================================================================

#if (APP_CONTEXT == APP_CTX_WIN32NT)
	#pragma comment(lib, "libIris.lib")
	#pragma comment(lib, "libSock.lib")

#elif (COM_CONTEXT == APP_CTX_LINUX)
	
#endif


// ===================================================================
// GLOBAL
// ===================================================================

// Objet permettant d'envoyer des messages vers Iris
C_IrisInterface iris;


// Condition d'arrêt des threads
bool stopServer = false;
bool stopClients = false;



// ===================================================================
// STRUCT
// ===================================================================

// Message envoyé d'un client vers le serveur pour lui demander 
// de réaliser un calcul
struct S_Operation
{
	int op1;
	int op2;
	
	int operation;
};


// ===================================================================
// Messages vers Iris-Logging
// ===================================================================
void SendTrace (C_IrisLogMessage *pMsg, wchar_t *title)
{
	pMsg->SetMessage (title);
	pMsg->SetMessageType (C_IrisLogMessage::MSG_TRACE);

	iris.Send_Message (pMsg);
}


void SendInfo (C_IrisLogMessage *pMsg, wchar_t *title)
{
	pMsg->SetMessage (title);
	pMsg->SetMessageType (C_IrisLogMessage::MSG_INFO);

	iris.Send_Message (pMsg);
}


void SendWarning(C_IrisLogMessage *pMsg, wchar_t *title)
{
	pMsg->SetMessage (title);
	pMsg->SetMessageType (C_IrisLogMessage::MSG_WARNING);

	iris.Send_Message (pMsg);
}


void SendError (C_IrisLogMessage *pMsg, wchar_t *title, SockError_C er)
{
	pMsg->SetMessage (title);
	pMsg->SetMessageType (C_IrisLogMessage::MSG_ERROR);

	pMsg->ClearParameters ();
	pMsg->AddParameter_I32 (L"Code erreur", er.errorCode);
	pMsg->AddParameter_I32 (L"Code sous-erreur", er.subErrorCode);

	iris.Send_Message (pMsg);
}



// ===================================================================
// Thread Serveur
// ===================================================================
#if (APP_CONTEXT == APP_CTX_WIN32NT)

	DWORD WINAPI Thread_Server (LPVOID lpParameter)

#elif (APP_CONTEXT == APP_CTX_LINUX)

	void* Thread_Server (void* lpParameter)

#endif
{
	S_Operation op;

	C_IrisLogMessage msg;

	SockError_C er;
	unsigned int idServer;
	unsigned int idClient1 = 0, idClient2 = 0;

	msg.SetThread (L"Server");
	printf ("\nServer running ...");
	

	// Creation d'un serveur grace à la librairie de sockets (2 clients max)
	// ---------------------------------------------------------------------
	er = SK_NewServer (2, &idServer);

	if (er.errorCode == 0) 
		SendInfo (&msg, L"Creation du serveur");
	else
		SendError (&msg, L"Creation du serveur : ECHEC", er);



	// Ecoute sur le port 5000, 2 client max en attente
	// ---------------------------------------------------------------------
	er = SK_Listen (idServer, true, 2, 5000);
	
	if (er.errorCode == 0) 
		SendInfo (&msg, L"Ecoute sur port 5000");
	else
		SendError (&msg, L"Ecoute sur port 5000 : ECHEC", er);


	
	// On va accepter deux connexions l'une apres l'autre (tiemout de 2 sec)
	// ---------------------------------------------------------------------
	er = SK_Accept (idServer, 2000, &idClient1);
	
	if (er.errorCode == 0 && idClient1 != 0) 
		SendInfo (&msg, L"Attente de connexion client (timeout = 1s) : Connexion acceptee");
	
	else if (er.errorCode != 0)
		SendError (&msg, L"Attente de connexion client (timeout = 1s) : ECHEC", er);
	
	else
		SendWarning (&msg, L"Attente de connexion client (timeout = 1s) : TIMEOUT");


	
	er = SK_Accept (idServer, 2000, &idClient2);
	
	if (er.errorCode == 0 && idClient2 != 0) 
		SendInfo (&msg, L"Attente de connexion client (timeout = 1s) : Connexion acceptee");
	
	else if (er.errorCode != 0)
		SendError (&msg, L"Attente de connexion client (timeout = 1s) : ECHEC", er);
	
	else
		SendWarning (&msg, L"Attente de connexion client (timeout = 1s) : TIMEOUT");



	// On va se mettre en attente des calculs envoyés par les clients
	// --------------------------------------------------------------

	// Construction de la liste des sockets sur lesquels on se met en écoute
	// Ici on spécifie tous les clients (IDlink = 0) du serveur (ID = idServer)
	S_ReadList clientList;
	clientList.ID = idServer;
	clientList.IDlink = 0;

	// Variable pour connaitre le lien sur lequel une réception a eu lieu
	S_ReadList clientRead;

	// Longueur des données a recevoir et recues
	int length;

	do
	{

		// Ecoute avec timeout (500 ms). Le message attendu est le contenu d'une structure de
		// type S_Operation
		length = sizeof (op);
		er = SK_Read (&clientList, 1, (unsigned char*) &op, &length, 500, &clientRead);	

		msg.ClearParameters ();

		// On a reçu un message
		if (er.errorCode == 0 && clientRead.IDlink != 0 && length == sizeof (op)) 
		{
			// Log du message
			msg.ClearParameters ();

			if (op.operation == 0)
				msg.AddParameter_Str (L"Operation", L"+");
			else
				msg.AddParameter_Str (L"Operation", L"*");

			msg.AddParameter_I32 (L"Operande 1", op.op1);
			msg.AddParameter_I32 (L"Operande 2", op.op2);

			if (clientRead.IDlink == idClient1)
				SendTrace (&msg, L"Demande de calcul recue de Client A: ");
			else if (clientRead.IDlink == idClient2)
				SendTrace (&msg, L"Demande de calcul recue de Client B: ");


			// Traitement
			int resultat;

			if (op.operation == 0) resultat = op.op1 + op.op2;
			if (op.operation == 1) resultat = op.op1 * op.op2;


			// Renvoi du résultat au client qui nous a envoyé la demande de calcul (timeout = 1sec)
			length = sizeof (resultat);
			er = SK_Write (idServer, clientRead.IDlink, (unsigned char*) &resultat, &length, 1000);

			msg.ClearParameters ();


			// Messsage envoyé
			if (er.errorCode == 0 && length == sizeof (resultat)) 
				SendTrace (&msg, L"Envoi du resultat au client");
			
			// Erreur sur socket
			else if (er.errorCode != 0 ) {
				
				if (clientRead.IDlink == idClient1) {
					SendError (&msg, L"Envoi du resultat au client A: ECHEC", er);
					idClient1 = 0;
				}

				if (clientRead.IDlink == idClient2) {
					SendError (&msg, L"Envoi du resultat au client B: ECHEC", er);
					idClient2 = 0;
				}
				
				SK_Disconnect (idServer, clientRead.IDlink);
				goto END;
			}
			
			// Message partiellement envoyé "length != sizeof (resultat)"
			// Ici nous déconnectons le socket. En pratique il serait peut etre plus sage 
			// de refaire une tentative avec le reste des données non expédiées
			else { 
			
				if (clientRead.IDlink == idClient1) {
					SendWarning (&msg, L"Envoi du resultat au client A: TIMEOUT");
					idClient1 = 0;
				}
				if (clientRead.IDlink == idClient2) {
					SendWarning (&msg, L"Envoi du resultat au client B: TIMEOUT");
					idClient2 = 0;
				}

				SK_Disconnect (idServer, clientRead.IDlink);
			}
			
		}
		
		
		// Une erreur est survenu sur un socket
		// On deconnecte le lien en erreur
		else if (er.errorCode != 0) {

			if (clientRead.IDlink == idClient1) {
				SendError (&msg, L"Erreur sur le socket du client A", er);
				idClient1 = 0;
			}
			if (clientRead.IDlink == idClient2) {
				SendError (&msg, L"Erreur sur le socket du client B", er);
				idClient2 = 0;
			}

			SK_Disconnect (idServer, clientRead.IDlink);
			goto END;
		}
		
		
		// Message partiel (length != sizeof(op))
		// Ici nous déconnectons le socket. En pratique il serait peut etre plus sage 
		// de refaire une tentative avec le reste des données a recevoir
		else if (clientRead.IDlink != 0 && length> 0)
		{
			if (clientRead.IDlink == idClient1) {
				SendError (&msg, L"Reception partielle d'un message de Client A", er);
				idClient1 = 0;
			}

			if (clientRead.IDlink == idClient2) {
				SendError (&msg, L"Reception partielle d'un message de Client B", er);
				idClient2 = 0;
			}

			SK_Disconnect (idServer, clientRead.IDlink);
		}

		
		// Si length == -1, cela signifie que le client est déconnecté
		else if (clientRead.IDlink != 0 && length < 0)
		{
			if (clientRead.IDlink == idClient1) {
				SendWarning (&msg, L"Le client A s'est deconnecte");
				idClient1 = 0;
			}

		if (clientRead.IDlink == idClient2) {
				SendWarning (&msg, L"Le client B s'est deconnecte");
				idClient2 = 0;
			}

			SK_Disconnect (idServer, clientRead.IDlink);
		}

		
		// Timeout, on ne fait rien
		else {
		}


		// Si plus aucun client, on s'arrete
		if (idClient1 == 0 && idClient2 == 0) break;


	}
	while (stopServer == false);
	


END:

	// Fermeture du serveur
	// --------------------
	er = SK_DeleteCS (idServer);

	msg.ClearParameters ();
	SendInfo (&msg, L"Deconnexion");

	return 0;
}




// ===================================================================
// Thread Client A ou B
// ===================================================================
#if (APP_CONTEXT == APP_CTX_WIN32NT)

	DWORD WINAPI Thread_Client (LPVOID lpParameter)

#elif (APP_CONTEXT == APP_CTX_LINUX)

	void* Thread_Client (void* lpParameter)

#endif
{
	int i;

	S_ReadList list;
	S_Operation op;
	int resultat;
	SockError_C er;
	unsigned int idClient;
	unsigned int idLink;

	C_IrisLogMessage msg;

	// Est on le client A ou B ?
	// -------------------------
	if ( ((int) lpParameter) == 1) {
		msg.SetThread (L"Client A");
		printf ("\nClient A running ...");
	}
	else {
		msg.SetThread (L"Client B");
		printf ("\nClient B running ...");
	}



	// Creation d'un client grace à la librairie de sockets
	// ----------------------------------------------------
	er = SK_NewClient (&idClient);
	
	if (er.errorCode == 0) 
		SendInfo (&msg, L"Creation du client : OK");
	else {
	
		SendError (&msg, L"Creation du client : ECHEC", er);
		goto END;
	}

	
	// Connection au serveur, localhost port 5000, tiemout = 1sec
	// ----------------------------------------------------------
	er = SK_Connect (idClient, 1000, "127.0.0.1", 5000, &idLink);
	
	if (er.errorCode == 0 && idLink != 0) 
		SendInfo (&msg, L"Connexion au serveur (timeout = 1s)");
	
	else if (er.errorCode != 0 ) {
	
		SendError (&msg, L"Connexion au serveur (timeout = 1s) : ECHEC", er);
		goto END;
	}
	
	else {
		SendWarning (&msg, L"Connexion au serveur (timeout = 1s) : TIMEOUT");
		goto END;
	}


	list.ID = idClient;
	list.IDlink = idLink;

	
	// On envoie 10 messages au serveur pour lui demander de faire des calculs
	// -----------------------------------------------------------------------
	for (i = 0; i < 3; i ++)
	{
		// Preparation de l'opération. op.op1 et op.op2 sont les deux opérandes
		// op.operation est l'operation a réaliser (0 = +, 1 = *);
		op.op1 = rand () % 100;
		op.op2 = rand () % 100;
		op.operation = rand () % 2;
		
		// Longueur des données a recevoir et recues
		int length;

		// Envoi de "op" avec Timeout de 1sec
		length = sizeof (op);
		er = SK_Write (idClient, idLink, (unsigned char*) &op, &length, 1000);

		msg.ClearParameters ();

		// Messsage envoyé
		if (er.errorCode == 0 && length == sizeof (op)) 
			SendTrace (&msg, L"Envoi du calcul au serveur (timeout 1s)");
		
		// Erreur sur socket
		else if (er.errorCode != 0 ) {
			
			SendError (&msg, L"Envoi du calcul au serveur (timeout 1s) : ECHEC", er);
			goto END;
		}
		
		// Message partiellement envoyé "length != sizeof (op)"
		else { 
		
			SendWarning (&msg, L"Envoi du calcul au serveur (timeout 1s) : TIMEOUT");
			goto END;
		}


		// Lecture de la réponse (timeout de 1sec)
		length = sizeof (resultat);
		er = SK_Read (&list, 1, (unsigned char*) &resultat, &length, 1000, NULL);
		
		msg.ClearParameters ();

		// réponse ok
		if (er.errorCode == 0 && length == sizeof (resultat)) 
		{
			msg.AddParameter_I32 (L"Resultat", resultat);

			// Log du message
			SendTrace (&msg, L"Reception du resultat");
		}
		
		// Erreur sur socket
		else if (er.errorCode != 0 ) 
		{
			SendError (&msg, L"Reception du resultat : ECHEC", er);
			goto END;
		}
		
		// réponse partielle "length != sizeof (resultat)"
		else 
		{
			SendWarning (&msg, L"Reception du resultat : TIMEOUT");
			goto END;
		}
	
		if (stopClients == true) break;

		// On s'endort pour une durée aléatoire comprise entre 0 et 10sec
#if (APP_CONTEXT == APP_CTX_WIN32NT)
		Sleep (rand () % 5000);
		
#elif (APP_CONTEXT == APP_CTX_LINUX)
		
		usleep (5000000);
#endif


	}// for (i)


END:
	
	// Fermeture du client
	// -------------------
	er = SK_DeleteCS (idClient);

	msg.ClearParameters ();
	SendInfo (&msg, L"Deconnexion");

	return 0;
}

	



// ===================================================================
// ===================================================================
int main ()
{

	// Connexion à IRIS pour l'affichage messages
	// ------------------------------------------
	S_Error er;

	// Connexion
	er = iris.Connect ("127.0.0.1", 6000);
	if (er.errorCode != 0)
	{
		printf ("La connexion au serveur Iris-Logging a echouee (localhost, port 6000).");
		getchar ();
		return -1;
	}

	// On lui donne notre petit nom
	er = iris.Send_SetName (L"libSockets Test Application");



	// Creation des 3 threads (serveur, client A et client B) (WINDOWS)
	// ----------------------------------------------------------------

	// Les deux clients partagent la meme fonction
#if (APP_CONTEXT == APP_CTX_WIN32NT)

	HANDLE w_hServer;
	HANDLE w_hClientA;
	HANDLE w_hClientB;
	unsigned long w_ThreadID;

	w_hServer = CreateThread (NULL, NULL, Thread_Server, NULL, 0, &w_ThreadID);
	w_hClientA = CreateThread (NULL, NULL, Thread_Client, (void*) 1, 0, &w_ThreadID);

	// Petite pause pour etre sur que le client A se connecte le premier
	// car le serveur appelle client A le premier connecté
	Sleep (500);

	w_hClientB = CreateThread (NULL, NULL, Thread_Client, (void*) 2, 0, &w_ThreadID);



	// Creation des 3 threads (serveur, client A et client B) (LINUX)
	// ----------------------------------------------------------------

#elif (APP_CONTEXT == APP_CTX_LINUX)

	pthread_t w_hServer;
	pthread_t w_hClientA;
	pthread_t w_hClientB;

	pthread_create (&w_hServer, NULL, Thread_Server, NULL);
	pthread_create (&w_hClientA, NULL, Thread_Client, (void*) 1);

	// Petite pause pour etre sur que le client A se connecte le premier
	// car le serveur appelle client A le premier connecté
	usleep (500000);

	pthread_create (&w_hClientB, NULL, Thread_Client, (void*) 2);

#endif

	printf ("\nAppuyez sur Enter pour terminer l'application");
	getchar ();

	stopServer = true;
	stopClients = true;

	printf ("\nWait ...");
	
	#if (APP_CONTEXT == APP_CTX_WIN32NT)
		Sleep (rand () % 2000);
		
	#elif (APP_CONTEXT == APP_CTX_LINUX)
		
		usleep (2000000);
#endif

	return 0;
}
