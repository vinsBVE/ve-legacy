#include "TFonts.h"

/************************/
TFonts::TFonts()
/************************/
{
	_loaded=false;
	_name.nameRecord=0;
	_name.count=0;
	_cMap.cMapRecord=0;
	_cMap.count=0;
}

/************************/
void TFonts::_reset()
/************************/
{
	_loaded=false;
	if (_name.nameRecord) delete [] _name.nameRecord;
	_name.count=0;
	_name.nameRecord=0;
	if (_cMap.cMapRecord) delete [] _cMap.cMapRecord;
	_cMap.cMapRecord=0;
	_cMap.count=0;
}

/************************/
unsigned char *TFonts::getptr()
/************************/
{
	return _contents.getptr();
}

/************************/
unsigned char TFonts::_readUBYTE(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	return buf[pos];
}

/************************/
char TFonts::_readBYTE(int pos)
/************************/
{
	char *buf=(char *)_contents.getptr();
	return buf[pos];
}

/************************/
unsigned short TFonts::_readUSHORT(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	unsigned short ret=buf[pos];
	ret<<=8;
	ret|=buf[pos+1];
	return ret;
}

/************************/
short TFonts::_readSHORT(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	short ret=buf[pos];
	ret<<=8;
	ret|=buf[pos+1];
	return ret;
}

/************************/
unsigned int TFonts::_readULONG(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	unsigned int ret=buf[pos];
	ret<<=8;
	ret|=buf[pos+1];
	ret<<=8;
	ret|=buf[pos+2];
	ret<<=8;
	ret|=buf[pos+3];
	return ret;
}

/************************/
int TFonts::_readLONG(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	int ret=buf[pos];
	ret<<=8;
	ret|=buf[pos+1];
	ret<<=8;
	ret|=buf[pos+2];
	ret<<=8;
	ret|=buf[pos+3];
	return ret;
}

/************************/
TFonts::Tfixed TFonts::_readFIXED(int pos)
/************************/
{
	// 0x00015000 => 1.5
	Tfixed ret;
	ret.main=_readUSHORT(pos);
	ret.secondary=_readUSHORT(pos+2)>>12;// decalage de 12 a priori...
	return ret;
}

/************************/
float TFonts::_readF2DOT14(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	float ret=(((buf[pos]&0x3F)<<8)+buf[pos+1])/16384.0;
	switch(buf[pos]&0xC0)
	{
	case 0x40:
		ret+=1;
	break;
	case 0x80:
		ret-=2;
	break;
	case 0xC0:
		ret-=1;
	break;
	default:
		break;
	}
	return ret;
}

/************************/
string TFonts::_readTAG(int pos)
/************************/
{
	unsigned char *buf=_contents.getptr();
	string ret;
	int a;
	for(a=0;a<4;a++)
		ret+=buf[pos+a];
	return ret;
}

/************************/
string TFonts::_readUnicode16(int pos,int length)
/************************/
{
	unsigned char *buf=_contents.getptr();
	string ret;
	int a;
	for(a=1;a<length;a+=2)
		ret+=buf[pos+a];
	return ret;
}

/************************/
string TFonts::_readString(int pos,int length)
/************************/
{
	unsigned char *buf=_contents.getptr();
	string ret;
	int a;
	for(a=0;a<length;a++)
		ret+=buf[pos+a];
	return ret;
}

/************************/
TFonts::TName TFonts::getName()
/************************/
{
	return _name;
}

/************************/
void TFonts::_analyzeTableName()
/************************/
{
	int offset,stringsoffset,b;
	offset=_table[NAME].offset+2;
	_name.count=_readUSHORT(offset);
	_name.nameRecord=new TNameRecord[_name.count];
	offset+=2;
	stringsoffset=_table[NAME].offset+_readUSHORT(offset);
	offset+=2;
	for(b=0;b<_name.count;b++)
	{
		_name.nameRecord[b].platformID=_readUSHORT(offset);
		offset+=2;
		_name.nameRecord[b].encodingID=_readUSHORT(offset);
		offset+=2;
		_name.nameRecord[b].languageID=_readUSHORT(offset);
		offset+=2;
		_name.nameRecord[b].nameID=_readUSHORT(offset);
		offset+=2;
		_name.nameRecord[b].length=_readUSHORT(offset);
		offset+=2;
		_name.nameRecord[b].offset=_readUSHORT(offset);
		offset+=2;
		switch(_name.nameRecord[b].platformID)
		{
		case 0://unicode
			switch(_name.nameRecord[b].encodingID)
			{
			case 0://1.0
			break;
			case 1://1.1
			break;
			case 2://ISO 10646:1193
			break;
			case 3://2.0 basic multilanguage plane (BMP)
				_name.nameRecord[b].value=_readUnicode16(_name.nameRecord[b].offset+stringsoffset,_name.nameRecord[b].length);
			break;
			case 4://2.0 full directory
			break;
			default:
			break;
			}
		break;
		case 1://mac
			switch(_name.nameRecord[b].encodingID)
			{
			case 0://Roman
				_name.nameRecord[b].value=_readString(_name.nameRecord[b].offset+stringsoffset,_name.nameRecord[b].length);
			break;
			case 1://Japanese
			break;
			case 2://Chinese (Traditional)
			break;
			case 3://Korean
			break;
			case 4://Arabic
			break;
			case 5://Hebrew
			break;
			case 6://Greek
			break;
			case 7://Russian
			break;
			case 8://RSymbol
			break;
			case 9://Devanagari
			break;
			case 10://Gurmukhi
			break;
			case 11://Gujarati
			break;
			case 12://Oriya
			break;
			case 13://Bengali
			break;
			case 14://Tamil
			break;
			case 15://Telugu
			break;
			case 16://Kannada
			break;
			case 17://Malayalam
			break;
			case 18://Sinhalese
			break;
			case 19://Burmese
			break;
			case 20://Khmer
			break;
			case 21://Thai
			break;
			case 22://Laotian
			break;
			case 23://Georgian
			break;
			case 24://Armenian
			break;
			case 25://Chinese (Simplified)
			break;
			case 26://Tibetan
			break;
			case 27://Mongolian
			break;
			case 28://Geez
			break;
			case 29://Slavic
			break;
			case 30://Vietnamese
			break;
			case 31://Sindhi
			break;
			case 32://Uninterpreted
			break;
			default:
			break;
			}
		break;
		case 2://ISO
		break;
		case 3://microsoft
			switch(_name.nameRecord[b].encodingID)
			{
			case 0://Symbol
			break;
			case 1://Unicode BMP only
				_name.nameRecord[b].value=_readUnicode16(_name.nameRecord[b].offset+stringsoffset,_name.nameRecord[b].length);
			break;
			case 2://ShiftJIS
			break;
			case 3://PRC
			break;
			case 4://Big5
			break;
			case 5://Wansung
			break;
			case 6://Johab
			break;
			case 7://Reserved
			break;
			case 8://Reserved
			break;
			case 9://Reserved
			break;
			case 10://Unicode full repertoire
			break;
			default:
			break;
			}
		break;
		case 4://custom
		break;
		default:
		break;
		}
		switch(_name.nameRecord[b].nameID)
		{
		case 3://font ID
			if (_name.nameRecord[b].value.length()>0) _name.fontID=_name.nameRecord[b].value;
		break;
		case 4://full name
			if (_name.nameRecord[b].value.length()>0) _name.fullName=_name.nameRecord[b].value;
		break;
		case 5://version
			if (_name.nameRecord[b].value.length()>0) _name.version=_name.nameRecord[b].value;
		break;
		case 19://sample text
			if (_name.nameRecord[b].value.length()>0) _name.sampleText=_name.nameRecord[b].value;
		break;
		default:
		break;
		}
	}
}

/************************/
void TFonts::_analyzeTableCmap()
/************************/
{
	int offset,a,b,c,segCount,endCount,startCount,idDelta,idRangeOffset;
	offset=_table[CMAP].offset+2;
	_cMap.count=_readUSHORT(offset);
	_cMap.cMapRecord=new TCMapRecord[_cMap.count];
	for(a=0;a<_cMap.count;a++)
	{
		for(b=0;b<=65536;b++)
			_cMap.cMapRecord[a].glyphMapping.Unicode[b]=0;
		for(b=0;b<=256;b++)
			_cMap.cMapRecord[a].glyphMapping.Apple[b]=0;
		offset=_table[CMAP].offset+4+a*8;
		_cMap.cMapRecord[a].platformID=_readUSHORT(offset);
		offset+=2;
		_cMap.cMapRecord[a].encodingID=_readUSHORT(offset);
		offset+=2;
		offset=_table[CMAP].offset+_readULONG(offset);
		switch(_readUSHORT(offset))
		{
		case 0://byte encoding (Apple)
			offset+=4;
			_cMap.cMapRecord[a].languageID=_readUSHORT(offset);
			offset+=2;
			for(b=0;b<256;b++)
				_cMap.cMapRecord[a].glyphMapping.Apple[b]=_readUBYTE(offset+b);
		break;
		case 2://High-byte mapping through table
			printf("High-byte mapping through table\n");
		break;
		case 4://Segment mapping to delta values
			offset+=4;
			_cMap.cMapRecord[a].languageID=_readUSHORT(offset);
			offset+=2;
			segCount=_readUSHORT(offset)/2;//segCount
			offset+=8;	
			for(c=0;c<segCount;c++)
			{
				endCount=_readUSHORT(offset+c*2);
				startCount=_readUSHORT(offset+c*2+segCount*2+2);//+2 pour le "reservedPad"
				idDelta=_readSHORT(offset+c*2+segCount*4+2);
				idRangeOffset=_readUSHORT(offset+c*2+segCount*6+2);
				if (idRangeOffset==0)
				{
					if (endCount!=65535)
					{
						for(b=startCount;b<=endCount;b++)
						{
							_cMap.cMapRecord[a].glyphMapping.Unicode[b]=b+idDelta;
						}
					}
				}
				else
				{
					for(b=startCount;b<=endCount;b++)
					{
						_cMap.cMapRecord[a].glyphMapping.Unicode[b]=_readUSHORT(offset+c*2+segCount*6+2+2*(b-startCount)+idRangeOffset);
					}
				}
			}
		break;
		case 6://Trimmed table mapping
			offset+=4;
			_cMap.cMapRecord[a].languageID=_readUSHORT(offset);
			offset+=2;
			startCount=_readUSHORT(offset);
			offset+=2;
			endCount=_readUSHORT(offset);
			offset+=2;
			for(b=0;b<endCount;b++)
			{
				_cMap.cMapRecord[a].glyphMapping.Unicode[b+startCount]=_readUSHORT(offset+b*2);
			}
		break;
		default:
		break;
		}
	}
}

void TFonts::_analyzeTableHead()
{

}

/************************/
bool TFonts::_analyze()
/************************/
{
	Tfixed sign;
	string tag;
	int a,nbre_tables;
	_reset();
	sign=_readFIXED(0);
	if ((sign.main==1)&&(sign.secondary==0))
	{
		_loaded=true;
		nbre_tables=_readUSHORT(4);
		for(a=0;a<nbre_tables;a++)
		{
			tag=_readTAG(a*16+12);
			if (tag=="name\0")
			{
				_table[NAME].offset=_readULONG(a*16+20);
				_table[NAME].length=_readULONG(a*16+24);
			}
			if (tag=="cmap\0")
			{
				_table[CMAP].offset=_readULONG(a*16+20);
				_table[CMAP].length=_readULONG(a*16+24);
			}
			if (tag=="head\0")
			{
				_table[HEAD].offset=_readULONG(a*16+20);
				_table[HEAD].length=_readULONG(a*16+24);
			}
		}
		//tables independantes
		_analyzeTableName();
		_analyzeTableCmap();
		_analyzeTableHead();
		//tables dependantes

	}
	return _loaded;
}

/************************/
bool TFonts::loadfromfile(char *filename)
/************************/
{
	_reset();
	if (_contents.loadfromfile(filename))
	{
		_analyze();//positionne _loaded
	}
	else
	{
		_loaded=false;
	}
	return _loaded;
}

/************************/
bool TFonts::setDatas(TDynBuffer datas)
/************************/
{
	_reset();
	_contents=datas;
	_analyze();//positionne _loaded
	return _loaded;
}

/************************/
TFonts::TGlyph TFonts::getUnicodeGlyph(int unicode)
/************************/
{
	int a;
	TCMapRecord *record;
	TGlyph ret;
	for(a=0;a<_cMap.count;a++)
	{
		record=&(_cMap.cMapRecord[a]);
		if ((record->platformID==3)&&(record->encodingID==1))//Microsoft Unicode
		{
			ret=_glyphTable[_cMap.cMapRecord[a].glyphMapping.Unicode[unicode]];
		}
	}
	return ret;
}

/************************/
TFonts::~TFonts()
/************************/
{
	_reset();
}
