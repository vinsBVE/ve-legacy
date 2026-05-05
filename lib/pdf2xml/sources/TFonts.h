/***************************************
* classe de gesion de fontes TTF       *
*                                      *
* ecrit par Jack3D 12 décembre 2007    *
****************************************/

#ifndef TFONTS_H_
#define TFONTS_H_

#include "dynbuffer.h"
#include <string>
using namespace std;

class TFonts
{
private:

	typedef struct Tfixed
	{
		unsigned short main;
		unsigned short secondary;
	}Tfixed;

	typedef struct TTable
	{
		unsigned int offset;
		unsigned int length;
	}TTable;

	typedef struct TGlyphMapping
	{
		unsigned short Apple[256];
		unsigned short Unicode[65536];
	}TGlyphMapping;

	typedef struct TCMapRecord
	{
		unsigned short platformID;
		unsigned short encodingID;
		unsigned short languageID;
		TGlyphMapping glyphMapping;
	}TCMapRecord;

	typedef struct TCMap
	{
		TCMapRecord *cMapRecord;
		int count;
	}TCMap;

public:

	typedef struct TNameRecord
	{
		unsigned short platformID;
		unsigned short encodingID;
		unsigned short languageID;
		unsigned short nameID;
		unsigned short length;
		unsigned short offset;
		string value;
	}TNameRecord;

	typedef struct TName
	{
		TNameRecord *nameRecord;
		int count;
		string fontID;
		string fullName;
		string version;
		string sampleText;
	}TName;

	typedef struct TBounds
	{
		int xMin;
		int xMax;
		int yMin;
		int yMax;
	}TBounds;

	typedef struct TGlyph
	{
		string glyphName;
		TBounds	bounds;
	}TGlyph;


	typedef struct THead
	{
		TBounds globalGlyphBounds;
	}THead;

private:

	TDynBuffer _contents;
	bool _loaded;
	enum {HEAD,CMAP,NAME};
	TTable _table[3];
	TName _name;
	TCMap _cMap;
	TGlyph _glyphTable[65536];
	THead _header;
	void _reset();
	unsigned char _readUBYTE(int pos);
	char _readBYTE(int pos);
	unsigned short _readUSHORT(int pos);
	short _readSHORT(int pos);
	unsigned int _readULONG(int pos);
	int _readLONG(int pos);
	Tfixed _readFIXED(int pos);
	float _readF2DOT14(int pos);
	string _readTAG(int pos);
	string _readUnicode16(int pos,int length);
	string _readString(int pos,int length);
	bool _analyze();
	void _analyzeTableName();
	void _analyzeTableCmap();
	void _analyzeTableHead();

public:

	unsigned char *getptr();
	TFonts();
	~TFonts();
	bool loadfromfile(char *filename);
	bool setDatas(TDynBuffer datas);
	TName getName();
	TGlyph getUnicodeGlyph(int unicode);
};

#endif /*TFONTS_H_*/
