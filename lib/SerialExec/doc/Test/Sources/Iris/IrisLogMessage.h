#ifndef IRISMSG
#define IRISMSG

//=================================================================
//
// I - N - C - L - U - D - E
//
//=================================================================

#include "libIris.h"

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
class C_Str;
class C_IrisLogParam;

// ----------------------------------------------------------------------------------------------------------
// Encapsulation of a message
// ----------------------------------------------------------------------------------------------------------
class LIBIRIS_API C_IrisLogMessage
{
friend class C_IrisInterface;

public :
	enum E_MsgType {MSG_ERROR = 0, MSG_WARNING, MSG_INFO, MSG_TRACE, MSG_DEBUG};

	C_IrisLogMessage ();
	~C_IrisLogMessage ();

	void SetMessage (wchar_t* pMessage);
	void SetThread (wchar_t* pThread);
	void SetObject (wchar_t* pObject);
	void SetMethod(wchar_t* pMethod);
	void SetContext (wchar_t* pContext);
	void SetChannel (int channel);
	void SetMessageType (E_MsgType type);
	void SetDate (unsigned int dateLow, unsigned int dateHigh);


	wchar_t* GetMessage ();
	wchar_t* GetThread ();
	wchar_t* GetObject ();
	wchar_t* GetMethod();
	wchar_t* GetContext ();
	int GetChannel ();
	E_MsgType GetMessageType ();
	void GetDate (unsigned int *dateLow, unsigned int *dateHigh);

	void ClearParameters ();
	void AddParameter_Str (wchar_t* name, wchar_t* value);
	void AddParameter_U32 (wchar_t* name, unsigned int value);
	void AddParameter_I32 (wchar_t* name, int value);


private :

	S_Error TranslateMessage (C_DataBuffer *pBuffer);
	void AddParam (C_IrisLogParam* pParam);
	unsigned int CopyString (wchar_t *from, wchar_t *to);

	E_MsgType type;
	int channel;

	C_Str *pMsg;
	C_Str *pThread;
	C_Str *pObject;
	C_Str *pMethod;
	C_Str *pContext;

	unsigned int dateLow;
	unsigned int dateHigh;

	C_IrisLogParam* pFirstParam;
	C_IrisLogParam* pLastParam;

};


#endif

