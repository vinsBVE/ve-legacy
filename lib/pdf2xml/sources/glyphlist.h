/***********************************************************************
* Adobe Glyph List                                                     *
* http://partners.adobe.com/public/developer/en/opentype/glyphlist.txt *
*                                                                      *
* ecrit par Jack3D 18 juillet 2007                                     *
*                                                                      *
* ajout fonte Zapf Dingbats, 10 décembre 2007                          *
* http://unicode.org/Public/MAPPINGS/VENDORS/ADOBE/zdingbat.txt        *
************************************************************************/

#ifndef GLYPHLIST_H
#define GLYPHLIST_H

#include "linkedlist.h"
#include <string>
using namespace std;

/************************/
class TGlyphList
/************************/
{
	typedef struct
	{
		string unicode;
		string glyph;
	}glyphelement;

	TList <glyphelement> *glyphtable;
	void init_A();
	void init_B();
	void init_C();
	void init_D();
	void init_E();
	void init_F();
	void init_G();
	void init_H();
	void init_I();
	void init_J();
	void init_K();
	void init_L();
	void init_M();
	void init_N();
	void init_O();
	void init_P();
	void init_Q();
	void init_R();
	void init_S();
	void init_T();
	void init_U();
	void init_V();
	void init_W();
	void init_X();
	void init_Y();
	void init_Z();
	void init_a();
	void init_b();
	void init_c();
	void init_d();
	void init_e();
	void init_f();
	void init_g();
	void init_h();
	void init_i();
	void init_j();
	void init_k();
	void init_l();
	void init_m();
	void init_n();
	void init_o();
	void init_p();
	void init_q();
	void init_r();
	void init_s();
	void init_t();
	void init_u();
	void init_v();
	void init_w();
	void init_x();
	void init_y();
	void init_z();
	void AddGlyph(TList <glyphelement> *glyphtable,string unicode,string name);

public :
	TGlyphList();
	~TGlyphList();
	string search(string glyphname);
};

#endif // GLYPHLIST_H
