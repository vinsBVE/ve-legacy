/***********************************************************************
* PDF2XML, convertisseur de format pdf en xml+ressources associés      *
* ecrit par Jack3D le 5 avril 2007                                     *
************************************************************************/

#include <stdio.h>
#include <string>
using namespace std;
#include "pdf.h"
#include "template.h"
#ifdef WIN32
#include <windows.h>// pour la couleur
#endif
enum {BUFSIZE=1024};

#define MODEHELP      1
#define MODEDEBUG     2
#define MODEVERBOSE   4
#define MODEANSICOLOR 8
#define MODESORTTEXT  16
#define MODENOIMAGES  32

/*
couleurs ANSI

reset \e[0m
inversion fond<->texte \e[7m

couleurs      texte     fond
Noir        \e[0;30m  \e[0;40m
Rouge       \e[0;31m  \e[0;41m
Vert        \e[0;32m  \e[0;42m
Brun        \e[0;33m  \e[0;43m
Bleu        \e[0;34m	\e[0;44m
Pourpre     \e[0;35m	\e[0;45m
Cyan        \e[0;36m	\e[0;46m
Gris        \e[0;37m	\e[0;47m
Gris sombre \e[1;30m	\e[1;40m
Rouge vif   \e[1;31m	\e[1;41m
Vert vif    \e[1;32m	\e[1;42m
Jaune       \e[1;33m	\e[1;43m
Bleu vif    \e[1;34m	\e[1;44m
Pourpre vif \e[1;35m	\e[1;45m
Cyan vif    \e[1;36m	\e[1;46m
Blanc       \e[1;37m	\e[1;47m

couleurs WINDOWS

NOIR  0
BLEU  1
VERT  2
CYAN  3
ROUGE 4
ROSE  5
JAUNE 6
BLANC 7

*/
/************************/
void mess_info(int mode,int maskmode,char *message,char newline)
/************************/
{
#ifdef WIN32
	char messwin[BUFSIZE];
	HANDLE hCmd = NULL;
	CONSOLE_SCREEN_BUFFER_INFO consoleInfo;
#endif
	if (mode&maskmode)
	{
		if (newline)
		{
			printf("\n\0");
			if (mode&MODEANSICOLOR)
			{
#ifdef WIN32
				hCmd = GetStdHandle(STD_OUTPUT_HANDLE);
				GetConsoleScreenBufferInfo(hCmd, &consoleInfo);
				SetConsoleTextAttribute(hCmd, (short) (3| FOREGROUND_INTENSITY));
				printf("[INFO] \0");
				SetConsoleTextAttribute(hCmd, consoleInfo.wAttributes);
#else
				printf("\e[1;36m[INFO]\e[0m \0");//cyan vif
#endif
			}
			else
				printf("[INFO] \0");
		}
#ifdef WIN32
		CharToOem(message,messwin);
		printf(messwin);
#else
		printf(message);
#endif
	}
}

/************************/
void mess_erreur(int mode,int maskmode,char *message,char newline)
/************************/
{
#ifdef WIN32
	char messwin[BUFSIZE];
	HANDLE hCmd = NULL;
	CONSOLE_SCREEN_BUFFER_INFO consoleInfo;
#endif
	if (mode&maskmode)
	{
		if (newline)
		{
			printf("\n\0");
			if (mode&MODEANSICOLOR)
			{
#ifdef WIN32
				hCmd = GetStdHandle(STD_OUTPUT_HANDLE);
				GetConsoleScreenBufferInfo(hCmd, &consoleInfo);
				SetConsoleTextAttribute(hCmd, (short) (4| FOREGROUND_INTENSITY));
				printf("[ERREUR] \0");
				SetConsoleTextAttribute(hCmd, consoleInfo.wAttributes);
#else
				printf("\e[1;31m[ERREUR]\e[0m \0");//rouge vif
#endif
			}
			else
				printf("[ERREUR] \0");
		}
#ifdef WIN32
		CharToOem(message,messwin);
		printf(messwin);
#else
		printf(message);
#endif
	}
}

// elle doit surement exister dans une lib standart, mais pas trouvé
/************************/
string getfilename(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	ret=path.substr(a+1);
	return ret;
}
/************************/
string getfilenamenoext(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	ret=path.substr(a+1);
	a=ret.find_last_of(".\0");
	ret=ret.substr(0,a);
	return ret;
}

/************************/
string getpath(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	if (a!=string::npos) ret=path.substr(0,a);
	return ret;
}

/************************/
int tritexty(pdf_content *c1,pdf_content *c2)
/************************/
{
	int a=0;
	if ((c1->type==PDF_CONTENTTEXT)&&(c2->type==PDF_CONTENTTEXT))
	{
		if (c1->datatxt.taille>c2->datatxt.taille)
		{
			if (c2->datatxt.y<(c1->datatxt.y-c1->datatxt.taille*3/4)) a=-1;
			if (c2->datatxt.y>(c1->datatxt.y+c1->datatxt.taille*3/4)) a=1;
		}
		else
		{
			if (c1->datatxt.y<(c2->datatxt.y-c2->datatxt.taille*3/4)) a=1;
			if (c1->datatxt.y>(c2->datatxt.y+c2->datatxt.taille*3/4)) a=-1;
		}
	}
	else
	{
		a=1;
		if (c1->type==PDF_CONTENTTEXT) a=-1;
	}
	return a;
}

/************************/
int tritextx(pdf_content *c1,pdf_content *c2)
/************************/
{
	int a=0;
	if ((c1->type==PDF_CONTENTTEXT)&&(c2->type==PDF_CONTENTTEXT))
	{
		a=(c1->datatxt.x>c2->datatxt.x)?1:((c1->datatxt.x==c2->datatxt.x)?0:-1);
	}
	else
		a=1;
	return a;
}

/************************/
int main(int argc,char **argv)
/************************/
{
	int a,b,c=0;
	int help=0;
	int mode=0;
	int argfilename=0,argfolddest=0,argtemplname=0;
	int opening;
	bool encodage,strictunicode=true;//special DI, faudra unifier lorsque les encodages seront OK
	string filename,str,encodingfileerror;
	TPDFReader pdf;
	pdf_structure *pdf_s;
	pdf_page *pdf_p;
	pdf_content *pdf_data;
	TTemplate xml;
	char printfbuf[BUFSIZE];// utilisé pour le preformattage des messages verbose/debug
//	unsigned short widebuf[BUFSIZE];// chaine intermediaire pour windows (ascii->wide->utf8)
	for(a=1;a<argc;a++)
	{
		if (argv[a][0]=='-')
		{
			for(b=1;argv[a][b];b++)
			{
				//ajout des options ici
				if (argv[a][b]=='h') mode|=MODEHELP;
				if (argv[a][b]=='b') mode|=MODEDEBUG;
				if (argv[a][b]=='v') mode|=MODEVERBOSE;
				if (argv[a][b]=='c') mode|=MODEANSICOLOR;
				if (argv[a][b]=='s') mode|=MODESORTTEXT;
				if (argv[a][b]=='i') mode|=MODENOIMAGES;
				if (argv[a][b]=='d') c=1;
				if (argv[a][b]=='t') c=2;
			}
		}
		else
		{
			switch(c)
			{
			case 1:
				argfolddest=a;
			break;
			case 2:
				argtemplname=a;
			break;
			default:
				argfilename=a;
			}
		}
	}
	if (argfilename==0)
		mode|=MODEHELP; //apparament l'utilisateur n'a pas donné de nom de fichier, on affiche l'aide
	else
	{
#ifdef WIN32
		mess_info(mode,MODEDEBUG|MODEVERBOSE,"PDF2XML version WINDOWS\0",1);
#else
		mess_info(mode,MODEDEBUG|MODEVERBOSE,"PDF2XML version LINUX\0",1);
#endif
		mess_info(mode,MODEDEBUG,"mode DEBUG activé !!\0",1);
		mess_info(mode,MODEVERBOSE,"mode VERBOSE activé\0",1);
		filename=argv[argfilename];
		sprintf(printfbuf,"fichier PDF %s\0",filename.c_str());
		mess_info(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
		if (!(opening=pdf.openfile(filename)))
		{
			filename=ansi_2_utf8(filename);
			if (!(mode&MODENOIMAGES))
			{
				if (argfolddest)
				{
#ifdef WIN32
					str=argv[argfolddest];
					str+="\\\0";
					str+=getfilenamenoext(argv[argfilename]);
					str+="_files\\\0";
#else
					str=argv[argfolddest];
					str+="/\0";
					str+=getfilenamenoext(argv[argfilename]);
					str+="_files/\0";
#endif
				}
				else
				{
#ifdef WIN32
					str=getpath(argv[argfilename]);
					if (str=="\0")
						str+=".\\\0";
					else
						str+="\\\0";
					str+=getfilenamenoext(argv[argfilename]);
					str+="_files\\\0";
#else
					str=getpath(argv[argfilename]);
					if (str=="\0")
						str+="./\0";
					else
						str+="/\0";
					str+=getfilenamenoext(argv[argfilename]);
					str+="_files/\0";
#endif
				}
				pdf.setworkingdir(str);
			}
#ifdef WIN32
			str=getpath(argv[0]);
			if (str=="\0")
				str+=".\\cmyk2rgb.png\0";
			else
				str+="\\cmyk2rgb.png\0";
#else
			str=getpath(argv[0]);
			if (str=="\0")
				str+="./cmyk2rgb.png\0";
			else
				str+="/cmyk2rgb.png\0";
#endif
			pdf.setpngcmyk(str);
			xml.setkeys("!","!beginloop","!endloop");
			mess_info(mode,MODEDEBUG,"ouverture OK du fichier\0",1);
			sprintf(printfbuf,"version %.1f\0",pdf.getversion()/10.0);
			mess_info(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
			pdf_s=pdf.getstructure();
			sprintf(printfbuf,"%d pages trouvés\0",pdf_s->nbrepages);
			mess_info(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
			xml.addgroup();
			sprintf(printfbuf,"%d\0",pdf_s->nbrepages);
			xml.addtoken("nombrepages",printfbuf);
			sprintf(printfbuf,"%.1f\0",pdf.getversion()/10.0);
			xml.addtoken("versionpdf",printfbuf);
			xml.addtoken("originalpdf",filename.c_str());
			xml.addloop("page");
			xml.addloop("font");
encodage=true;
encodingfileerror=getpath(argv[0]);
#ifdef WIN32
if (encodingfileerror=="\0")
	encodingfileerror=".\\encoding.err\0";
else
	encodingfileerror+="\\encoding.err\0";
#else
if (encodingfileerror=="\0")
	encodingfileerror="./encoding.err\0";
else
	encodingfileerror+="/encoding.err\0";
#endif
			for(a=0;a<pdf_s->nbrepages;a++)
			{
if (encodage||!strictunicode)
{
				if (mode&MODENOIMAGES)
					pdf_p=pdf.getpage(a,false,&encodage,strictunicode,encodingfileerror);
				else
					pdf_p=pdf.getpage(a,true,&encodage,strictunicode,encodingfileerror);
				sprintf(printfbuf,"page %d\0",a+1);
				mess_info(mode,MODEVERBOSE,printfbuf,1);
				sprintf(printfbuf,"page %d taille %f %f\0",a+1,pdf_p->cropx2-pdf_p->cropx1,pdf_p->cropy2-pdf_p->cropy1);
				mess_info(mode,MODEDEBUG,printfbuf,1);
				sprintf(printfbuf,"%d objets\0",pdf_p->contents.size());
				mess_info(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
				xml.selectroot();
				xml.selectloop("page");
				xml.addgroup();
				sprintf(printfbuf,"%d\0",a+1);
				xml.addtoken("pagenumero",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->canvasx2-pdf_p->canvasx1);
				xml.addtoken("pagetaillex",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->canvasy2-pdf_p->canvasy1);
				xml.addtoken("pagetailley",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->trimx1);
				xml.addtoken("cropx",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->trimy1);
				xml.addtoken("cropy",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->trimx2-pdf_p->trimx1);
				xml.addtoken("cropw",printfbuf);
				sprintf(printfbuf,"%f\0",pdf_p->trimy2-pdf_p->trimy1);
				xml.addtoken("croph",printfbuf);
				xml.addloop("layer");
				xml.selectloop("layer");
				xml.addgroup();
				xml.addloop("text");
				xml.addloop("img");
				xml.selectloop("text");
				b=0;
				if (mode&MODESORTTEXT)
				{
					pdf_p->contents.setfirstsortfunction(tritexty);
					pdf_p->contents.setsecondsortfunction(tritextx);
					pdf_p->contents.sort(false);
				}
				pdf_p->contents.gotobegin();
				while(pdf_data=pdf_p->contents.getnext())
				{
					switch(pdf_data->type)
					{
					case PDF_CONTENTTEXT:
/*
	cas du mediabox [ 0 0 100 70]
	page 1 :   crop [ 0 0  50 70]
	page 2 :   crop [50 0  50 70]
	(page A3 paysage, les 2 pages sont dessiné sur le meme media)
	des doublons apparaissent dans le PDF, on va donc les supprimer a l'export si les coordonnées sont a l'exterieur du crop
*/
//						if ((pdf_data->datatxt.x>=pdf_p->cropx1)&&(pdf_data->datatxt.x<=pdf_p->cropx2)&&(pdf_data->datatxt.y>=pdf_p->cropy1)&&(pdf_data->datatxt.y<=pdf_p->cropy2))
//						{
							if (b!=0)
							{
								xml.selectroot();
								xml.selectloop("page");
								xml.selectloop("layer");
								if (b>0)
								{
									xml.addgroup();
									xml.addloop("text");
									xml.addloop("img");
								}
								xml.selectloop("text");
							}
							xml.addgroup();
							xml.addtoken("textfontid",pdf_data->datatxt.fonte.c_str());
							xml.addtoken("textstring",pdf_data->datatxt.texte.c_str());
							sprintf(printfbuf,"%f\0",pdf_data->datatxt.x-pdf_p->cropx1);
							xml.addtoken("textx",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->datatxt.y-pdf_p->cropy1);
							xml.addtoken("texty",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->datatxt.taille);
							xml.addtoken("textfontsize",printfbuf);
							if (pdf_data->datatxt.texte.size()>50)
							{
								pdf_data->datatxt.texte.resize(50);
								pdf_data->datatxt.texte+="(...)\0";
							}
							sprintf(printfbuf,"texte [%f;%f] :%s\0",pdf_data->datatxt.x-pdf_p->cropx1,pdf_data->datatxt.y-pdf_p->cropy1,pdf_data->datatxt.texte.c_str());
							mess_info(mode,MODEDEBUG,printfbuf,1);
							b=0;
//						}
					break;
					case PDF_CONTENTIMG:
/*
	cas du mediabox [ 0 0 100 70]
	page 1 :   crop [ 0 0  50 70]
	page 2 :   crop [50 0  50 70]
	(page A3 paysage, les 2 pages sont dessiné sur le meme media)
	des doublons apparaissent dans le PDF, on va donc les supprimer a l'export si les coordonnées sont a l'exterieur du crop
*/
//						if ((pdf_data->dataimg.x>=pdf_p->cropx1)&&(pdf_data->dataimg.x<=pdf_p->cropx2)&&(pdf_data->dataimg.y>=pdf_p->cropy1)&&(pdf_data->dataimg.y<=pdf_p->cropy2))
//						{
							if (b!=1)
							{
								xml.selectroot();
								xml.selectloop("page");
								xml.selectloop("layer");
								if (b>1)
								{
									xml.addgroup();
									xml.addloop("text");
									xml.addloop("img");
								}
								xml.selectloop("img");
							}
							xml.addgroup();
							xml.addtoken("imgnomfichier",ansi_2_utf8(pdf_data->dataimg.url).c_str());
							xml.addtoken("imgcolorspace",pdf_data->dataimg.colorspace.c_str());
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.x-pdf_p->cropx1);
							xml.addtoken("imgposx",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.y-pdf_p->cropy1);
							xml.addtoken("imgposy",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.w);
							xml.addtoken("imglargeur",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.h);
							xml.addtoken("imghauteur",printfbuf);
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.rotx);
							xml.addtoken("imgrotationx",printfbuf);//en radian !
							sprintf(printfbuf,"%f\0",pdf_data->dataimg.roty);
							xml.addtoken("imgrotationy",printfbuf);
							sprintf(printfbuf,"[ [ %.2f , %.2f , %.2f ] [ %.2f , %.2f , %.2f ] [ %.2f , %.2f , %.2f ] ]\0",pdf_data->dataimg.matrix.getval(0,0),pdf_data->dataimg.matrix.getval(1,0),pdf_data->dataimg.matrix.getval(2,0),pdf_data->dataimg.matrix.getval(0,1),pdf_data->dataimg.matrix.getval(1,1),pdf_data->dataimg.matrix.getval(2,1),pdf_data->dataimg.matrix.getval(0,2)-pdf_p->cropx1,pdf_data->dataimg.matrix.getval(1,2)-pdf_p->cropy1,pdf_data->dataimg.matrix.getval(2,2));
							xml.addtoken("imgmatrix",printfbuf);
							xml.addtoken("imgclip",pdf_data->dataimg.clip);
							sprintf(printfbuf,"img [%.2f;%.2f] :%s\0",pdf_data->dataimg.x-pdf_p->cropx1,pdf_data->dataimg.y-pdf_p->cropy1,pdf_data->dataimg.url.c_str());
							mess_info(mode,MODEDEBUG,printfbuf,1);
							b=1;
//						}
					break;
					default:
					break;
					}
				}
				delete pdf_p;
}
			}
if (encodage||!strictunicode)
{
			if (argtemplname)
				str=argv[argtemplname];
			else
			{
#ifdef WIN32
				str=getpath(argv[0]);
				if (str=="\0")
					str=".\\!.xml\0";
				else
					str+="\\!.xml\0";
#else
				str=getpath(argv[0]);
				if (str=="\0")
					str="./!.xml\0";
				else
					str+="/!.xml\0";
#endif
			}
			if (xml.loadfromfile((char *)str.c_str()))
			{
				sprintf(printfbuf,"chargement OK du template %s\0",str.c_str());
				mess_info(mode,MODEDEBUG,printfbuf,1);
				sprintf(printfbuf,"creation du fichier %s.xml\0",getfilenamenoext(argv[argfilename]).c_str());
				mess_info(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
				if (argfolddest)
				{
					str=argv[argfolddest];
	#ifdef WIN32
					str+="\\\0";
	#else
					str+="/\0";
	#endif
					str+=getfilenamenoext(argv[argfilename]);
					str+=".xml\0";
				}
				else
				{
					if (getpath(filename.c_str())=="\0")
					{
						str=getfilenamenoext(argv[argfilename]);
						str+=".xml\0";
					}
					else
					{
		#ifdef WIN32
						str=getpath(argv[argfilename]);
						str+="\\\0";
						str+=getfilenamenoext(argv[argfilename]);
						str+=".xml\0";
		#else
						str=getpath(argv[argfilename]);
						str+="/\0";
						str+=getfilenamenoext(argv[argfilename]);
						str+=".xml\0";
		#endif
					}
				}
				if (xml.buildout(str))
				{
					sprintf(printfbuf,"le fichier XML final a été créé %s\0",str.c_str());
					mess_info(mode,MODEDEBUG,printfbuf,1);
				}
				else
				{
					sprintf(printfbuf,"impossible de creer le fichier %s\0",str.c_str());
					mess_info(mode,MODEDEBUG,printfbuf,1);
				}
			}
			else
			{
				sprintf(printfbuf,"template %s non trouvé ou verouillé\0",str.c_str());
				mess_erreur(mode,MODEDEBUG|MODEVERBOSE,printfbuf,1);
			}
			//pdf.printtrailer();
}
else
	mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"l'encodage est manquant sur l'une des fontes",1);
		}
		else
		{
			switch(opening)
			{
				case 1:
					mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"probleme ouverture du fichier\0",1);
				break;
				case 2:
					mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"ce fichier n'est pas un PDF\0",1);
				break;
				case 3:
					mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"ce PDF semble incomplet, ou malformé\0",1);
				break;
				case 4:
					mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"ce PDF est crypté, l'extraction est impossible\0",1);
				break;
				case 5:
					mess_erreur(mode,MODEDEBUG|MODEVERBOSE,"ce PDF est malformé\0",1);
				break;
			}
		}
	}
	if (mode&MODEHELP)
	{
#ifdef WIN32
		CharToOem("utilisation : pdf2xml [-vbhcsi] fichier.pdf [-d dossier/de/destination] [-t template.xml]\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-v : verbose mode, affiche un resumé de l'analyse du PDF\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-b : debug mode, affiche toute l'analyse en cours\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-h : affiche cette presente aide\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-c : les modes debug et verbose sont coloré\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-s : (sorting) classement des objets textes de haut en bas et de gauche a droite\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-i : PAS d'extraction des images contenu dans le pdf\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-d : precise le dossier final pour le xml et fichiers associés\n\0",printfbuf);printf(printfbuf);
		CharToOem("	-t : permet de choisir un fichier template different du ./!.xml de base\n\0",printfbuf);printf(printfbuf);
		CharToOem("par defaut le programme effectue son travail en silencieux, precisez le verbose ou le debug pour afficher l'analyse\n\0",printfbuf);printf(printfbuf);
		CharToOem("si l'option -d n'est pas specifié, le dossier de destination sera celui du pdf\n\0",printfbuf);printf(printfbuf);
#else
		printf("utilisation : pdf2xml [-vbhc] fichier.pdf [-d dossier/de/destination] [-t template.xml]\n\0");
		printf("	-v : verbose mode, affiche un resumé de l'analyse du PDF\n\0");
		printf("	-b : debug mode, affiche toute l'analyse en cours\n\0");
		printf("	-h : affiche cette presente aide\n\0");
		printf("	-c : les modes debug et verbose sont coloré\n\0");
		printf("	-s : (sorting) classement des objets textes de haut en bas et de gauche a droite\n\0");
		printf("	-i : PAS d'extraction des images contenu dans le pdf\n\0");
		printf("	-d : precise le dossier final pour le xml et fichiers associés\n\0");
		printf("	-t : permet de choisir un fichier template different du ./!.xml de base\n\0");
		printf("par defaut le programme effectue son travail en silencieux, precisez le verbose ou le debug pour afficher l'analyse\n\0");
		printf("si l'option -d n'est pas specifié, le dossier de destination sera celui du pdf\n\0");
#endif
	}
	mess_info(mode,MODEDEBUG|MODEVERBOSE,"bye !\0",1);
if (encodage||!strictunicode)
	return 0;
else
	return -1;
}
