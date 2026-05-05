/**********************************************************************
* convertisseur ascii <-> utf8, parce que rien n'est fiable la dedans *
*                                                                     *
* ecrit par Jack3D 24 avril 2007                                      *
***********************************************************************/

#ifndef UTF8_H
#define UTF8_H
#include <string>
using namespace std;

string ansi_2_utf8(string ascii);//caracteres sur 8 bits
string unicode_2_utf8(string unicode);//caracteres sur 16bits fixe
string utf8_2_ascii(string utf8);

#endif //UTF8_H
