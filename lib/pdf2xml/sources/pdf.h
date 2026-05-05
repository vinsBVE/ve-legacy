/***********************************************************************
* bibliotheque de lecture de PDF                                       *
* ecrit par Jack3D le 10 avril 2007                                    *
*                                                                      *
* basé sur le "PDF Reference, sixth edition Version 1.7 November 2006" *
* http://www.adobe.com/devnet/pdf/pdf_reference.html                   *
************************************************************************/

#ifndef PDFREADER_H
#define PDFREADER_H

#include <stdio.h>
#include <math.h>
#include <string>
using namespace std;
#include "linkedlist.h"
#include "inflate.h"
#include "LZWDecode.h"
#include "dynbuffer.h"
#include "circbuffer.h"
#include "matrice.h"
#include "utf8.h"
#include "bmp.h"
#include "phXPNG.h"
#include "glyphlist.h"
#include "encodingtable.h"
#include "phXPNG.h"
#include <time.h>
#ifdef WIN32
#include <direct.h>//mkdir windows
#else
#include <sys/stat.h>//mkdir linux
#endif

#ifndef M_PI
#define M_PI 3.14159265358979323846
#endif

typedef struct
{
	int nbrepages;
/************************/
}pdf_structure;
/************************/

typedef struct
{
	float x;
	float y;
	float taille;
	string fonte;
	string texte;
/************************/
}pdf_text;
/************************/

typedef struct
{
	TMatrice matrix;
	string url;
	string colorspace;
	string clip;
	double x;
	double y;
	double w;
	double h;
	double rotx;
	double roty;
/************************/
}pdf_img;
/************************/

typedef struct
{
	int type; // sera un PDF_CONTENTXXX
	pdf_text datatxt;
	pdf_img dataimg;
/************************/
}pdf_content;
/************************/

enum {
	PDF_CONTENTNULL,
	PDF_CONTENTTEXT,
	PDF_CONTENTIMG
};

typedef struct
{
	string ID;
	string nom;
/************************/
}pdf_font;
/************************/

typedef struct
{
	float canvasx1;
	float canvasy1;
	float canvasx2;
	float canvasy2;
	float cropx1;
	float cropy1;
	float cropx2;
	float cropy2;
	float trimx1;
	float trimy1;
	float trimx2;
	float trimy2;
	TList<pdf_content> contents; // liste de pdf_content
	TList<pdf_font> fonts; // liste de pdf_font, la liste de fonte se fera par page, ca fera des redondances si on veut toutes les pages, mais plus pratique a cas par cas
/************************/
}pdf_page;
/************************/

/************************/
class TPDFReader
/************************/
{
	enum {BUFSIZE=1024};

	enum {
/*
PDF supports eight basic types of objects:
Boolean values
Integer and real numbers
Strings
Names
Arrays
Dictionaries
Streams
The null object

rajouté pour un meilleur controle interne:
OBJNULL l'objet vide
OBJEND mode de terminaison immediate
OBJTOKEN c'est un nom sans le / initial, utilisé uniquement a l'interieur d'un flux (exemple BT et ET pour le texte sont des token)
OBJSTRH chaine hexa
OBJREF une reference indirecte (14 0 R par exemple)
OBJTRAILER un startxref a ete trouvé dans l'objet (qui est donc un trailer)

*/
		OBJNULL,
		OBJEND,
		OBJBOOL,
		OBJINT,
		OBJFLOAT,
		OBJSTR,
		OBJNAME,
		OBJTOKEN,
		OBJTAB,
		OBJDICO,
		OBJSTRH,
		OBJFLUX,
		OBJREF,
		OBJTRAILER,
/*
PDF provides five types of graphics objects:

A path object is an arbitrary shape made up of straight lines, rectangles, and cubic Bézier curves.
(le clip est une sous famille des paths)
A text object consists of one or more character strings that identify sequences of glyphs to be painted.
An inline image object uses a special syntax to express the data for a small image directly within the content stream.
A shading object describes a geometric shape whose color is an arbitrary function of position within the shape.
An external object (XObject) is an object defined outside the content stream and referenced as a named resource. The interpretation of an XObject depends on its type.

rajouté :
STREAMNULL stream non identifié
STREAMGRAPHIC objet graphique general, pour le moment je ne fait pas de difference entre les path/clip/xobject...

*/
		STREAMNULL,
		STREAMPATH,
		STREAMCLIP,
		STREAMTEXT,
		STREAMIMAGE,
		STREAMSHADING,
		STREAMEXT,
		STREAMGRAPHIC
	};
	
	typedef struct obj
	{
		int type; // sera un OBJXXX
		string key;// utilisé dans le cas d'un dico << /key1 objet1 /key2 objet2 >>
		string chaine;// String (+ hexa string)
		TList<struct obj> entries;// dictionnaire ou tableau
		int signe;
		int entier;//Integer...
		int decimal;
		int diviseur;//...and real numbers : float = entier + decimal/diviseur
		TDynBuffer stream;
		TList<pdf_content> contents;// liste de pdf_content, decomposition du stream pour obtenir les objets du style texte ou image
	/************************/
	}objet;
	/************************/

	typedef struct
	{
		objet *obj;
		int state;
		int typeobj;
	/************************/
	}memobj;
	/************************/

	typedef struct
	{
		objet *obj;
		int numero;
		int generation;
		long file_pointer;
	/************************/
	}xref_elem;
	/************************/

	typedef struct
	{
		TMatrice tmatrix;
		TMatrice tmatrixsecond;//utile pour faire les multiplicaton
		float textleading;
		float textfontsize;
	/************************/
	}textstate;
	/************************/

	typedef struct
	{
		TMatrice gmatrix;
		TMatrice gmatrixsecond;//utile pour faire les multiplicaton
		string path;
		int clip;//a 1, indique que le path est un clip (a inclure donc dans l'image)
	/************************/
	}graphicstate;
	/************************/

	typedef struct
	{
		string from;
		string to;
	/************************/
	}chartrans_elem;
	/************************/

	typedef struct
	{
		string ID;
		bool is16bits;
		TList<chartrans_elem> chartranslate;// liste de chartrans_elem
	/************************/
	}charmaping;
	/************************/

	typedef struct
	{
		string ID;
		string url;
		string colorspace;
	/************************/
	}imagemaping;
	/************************/

/****** variables *******/

	TList<xref_elem> xreftree;// liste de xref_elem
	FILE *fileptr;
string pdffilename;
	objet trailer;
	objet *objnull;
	int versionmajor;
	int versionminor;
	string workingdir;// utilisé pour y placer les fichiers externes (images, et + generalement les XObjects)
	string pngfilecmyktorgb;// chemin de l'image de conversion en PNG
	TBMP *cmyktorgb;// map de conversion quadrichromie CMYK en RGB
/****** fonctions privées *******/

	int is_whitespace(char c);
	int is_delimiter(char c);
	int is_numeric(char c);
	int is_crlf(char c);
	int is_float(char c);
	int is_octal(char c);
	float getfloat(objet *obj);
	objet *newobjet();
	void clear_xref();
	void load_xref(long pos);
	void load_obj(objet *obj,long pos);
	void printobj(objet *obj,int decalage);
	void printspaces(int nbre);
	objet *searchdico(objet *obj,string key,bool returnref);
	objet *searchxref(int numero);
	void build_strmobjs(objet *obj);
	void extractcmap(objet *obj,charmaping *cmap);
	void buildcmap(string name,charmaping *cmap);
	void builddifferencecmap(objet *obj,charmaping *cmap);
	string cmaptranslate(string str,charmaping *cmap);
	TBMP *cmyk_to_rgb(unsigned char *imgbuf,objet *descriptor);//imgbuf contient l'image en 32bits CMYK decompressé (chainage de CMYKCMYKCMYK...)
	TBMP *gray_to_rgb(unsigned char *imgbuf,objet *descriptor);//imgbuf contient l'image en 8bits niveau de gris decompressé
/****** fonctions publiques *******/

public:
	TPDFReader();
	~TPDFReader();
	int openfile(string filename);
	void closefile();
	int getversion();// version*10 : pour le 1.4, retournera 14
	void getinfo();
	void printtrailer();
	void showobj(int num);
	void setworkingdir(string directory);
	void setpngcmyk(string pngfile);
	pdf_structure *getstructure();
	pdf_page *getpage(int numero,bool withxobjects,bool *encodage,bool strictunicode,string encodingfileerror);
	void filespaces(int nbre,FILE *f);
	void fileobj(objet *obj,int decalage,string dir,FILE *f,TList<int> *objs);
	void buildtree(int numero=-1,string dir="\0",TList<int> *objs=0);
};

#endif //PDFREADER_H
