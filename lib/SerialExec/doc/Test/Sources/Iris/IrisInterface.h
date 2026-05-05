
#ifndef IRISINT
#define IRISINT

//=================================================================
//
// I - N - C - L - U - D - E
//
//=================================================================

#include "libIris.h"

#include "IrisLogMessage.h"

#if (IRIS_CONTEXT == IRIS_CTX_WIN32NT)	


#endif



//=================================================================
//
// D - E - F - I - N - E
//
//=================================================================


// =================================================================
//
// P - R - O - T - O - T - Y - P - E -S
//
// =================================================================

class C_DataBuffer;
class C_DataBufferList;
class C_Sockets;
class C_CS;

// ----------------------------------------------------------------------------------------------------------
// ----------------------------------------------------------------------------------------------------------

class LIBIRIS_API C_IrisInterface
{
public :
	
	enum E_FileFormat {TXT = 0};

	C_IrisInterface ();
	~C_IrisInterface ();
	
	void SetTimeOut (unsigned int timeOut);

	S_Error Connect (char* address, unsigned int port);
	S_Error Disconnect ();

	S_Error Send_SetName (wchar_t* appliName);
	S_Error Send_OpenFile (wchar_t* fileName, E_FileFormat ff, unsigned int channel);
	S_Error Send_CloseFile (wchar_t* fileName, E_FileFormat ff);
	S_Error Send_Message (C_IrisLogMessage *pMsg);

private :

	S_Error TranslateError (S_Error err);
	
	C_DataBuffer* GetBuffer ();
	void ReleaseBuffer (C_DataBuffer* buff);


	C_DataBufferList *pDataBuffList;
	C_CS *pcsBuff;
	C_CS *pcsSocket;

	static C_Sockets sockets;

	unsigned int sockID;
	unsigned int linkID;

	unsigned int timeOut;
};


#endif

