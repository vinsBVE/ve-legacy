/***************************************************************************
* tables d'encodage standart Adobe                                         *
*                                                                          *
* http://www.unicode.org/Public/MAPPINGS/VENDORS/APPLE/ROMAN.TXT           *
* http://www.unicode.org/Public/MAPPINGS/VENDORS/MICSFT/WINDOWS/CP1252.TXT *
* http://www.unicode.org/Public/MAPPINGS/VENDORS/ADOBE/stdenc.txt          *
*                                                                          *
* ecrit par Jack3D 18 juillet 2007                                         *
****************************************************************************/

#ifndef ENCODETABLE_H
#define ENCODETABLE_H

#include <string>
using namespace std;

/************************/
class TEncodeTable
/************************/
{
	int **table;
	enum {WINANSI,MACROMAN,STANDART};
public:
	TEncodeTable();
	~TEncodeTable();
	int *gettable(string name);
};

#endif // ENCODETABLE_H
