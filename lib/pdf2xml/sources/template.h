/***************************************
* routines de gestion de templates     *
*                                      *
* ecrit par Jack3D 1 avril 2007        *
****************************************/

#ifndef TEMPLATE_H
#define TEMPLATE_H

#include <string>
using namespace std;
#include "linkedlist.h"

/************************/
class TTemplate
/************************/
{
	typedef struct
	{
		string k;
		string v;
	/************************/
	}token;
	/************************/

	struct descgroup_;//necessaire pour la cohesion (descgroup_ appartient a TTemplate)

	typedef struct
	{
		string nom;
		TList<struct descgroup_> groups; // liste de descgroup
	/************************/
	}descloop;
	/************************/

	struct descgroup_
	{
		TList<token> tokens;// liste de token
		TList<descloop> loops;//liste de descloop
	/************************/
	};
	/************************/

	typedef struct descgroup_ descgroup;//necessaire pour la cohesion (descgroup designe la structure descgroup_)

	string buffer;
	string key_token;
	string key_bloop;
	string key_eloop;
	descloop root;
	descloop *currentloop;
	descgroup *currentgroup;
	string buildloop(descloop *l,string schema);
	string replacetokens(TList<token> *toks,string schema);
public:
	TTemplate();
	~TTemplate();
	int loadfromfile(char *filename);
	int buildout(string filename);
	void addloop(string n);
	void addgroup();
	void addtoken(string k,string v);
	int selectloop(string n);
	void selectgroup(int idx);
	void selectroot();
	void setkeys(string keytoken,string beginloop,string endloop);
};

#endif //TEMPLATE_H

/* exemple de code
	TTemplate t;
	t.setkeys("!","!beginloop","!endloop");
	t.addgroup();
	t.addtoken("nombrepages","2");
	t.addloop("page");
	t.addloop("font");
	t.selectloop("page");
	t.addgroup();
	t.addtoken("pagenumero","0");
	t.addtoken("pagetaillex","450");
	t.addtoken("pagetailley","300");
	t.addloop("text");
	t.addloop("img");
	t.selectloop("text");
	t.addgroup();
	t.addtoken("textfontid","341564548");
	t.addtoken("textstring","coucou !!");
	t.addgroup();
	t.addtoken("textfontid","-------");
	t.addtoken("textstring","encore un texte");
	t.addgroup();
	t.addtoken("textfontid","bababababa");
	t.addtoken("textstring","utututututut");

	t.selectroot();
	t.selectloop("page");
	t.addgroup();
	t.addtoken("pagenumero","1");
	t.addtoken("pagetaillex","500");
	t.addtoken("pagetailley","600");
	t.addloop("text");
	t.addloop("img");
	t.selectloop("img");
	t.addgroup();
	t.addtoken("imgnomfichier","pouet.jpg");
	t.addtoken("imgposx","1.05");
	t.addtoken("imgposy","5.05");
	t.selectroot();
	t.selectloop("page");
	t.selectloop("text");
	t.addgroup();
	t.addtoken("textfontid","-lllllllll-");
	t.addtoken("textstring","encore un texte");

	t.loadfromfile("!.xml");
	t.buildout("out.xml");
*/
