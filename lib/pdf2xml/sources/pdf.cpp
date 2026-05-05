/***********************************************************************
* bibliotheque de lecture de PDF                                       *
* ecrit par Jack3D le 10 avril 2007                                    *
*                                                                      *
* basé sur le "PDF Reference, sixth edition Version 1.7 November 2006" *
* http://www.adobe.com/devnet/pdf/pdf_reference.html                   *
************************************************************************/

#include "pdf.h"

/************************/
void TPDFReader::setworkingdir(string directory)
/************************/
{
	int a;
	string str;
#ifdef WIN32
	a=directory.find_last_of("\\\0");
	if (a==(directory.size()-1))
		workingdir=directory;
	else
	{
		workingdir=directory;
		workingdir+="\\\0";
	}
	a=-1;
	while((a=workingdir.find("\\\0",a+1))!=string::npos)
	{
		str=workingdir.substr(0,a);
		if (str.find(":")!=(str.size()-1)) mkdir(str.c_str());
	}
#else
	a=directory.find_last_of("/\0");
	if (a==(directory.size()-1))//on veut rajouter le slash de fin si l'utilisateur l'a omis
		workingdir=directory;
	else
	{
		workingdir=directory;
		workingdir+="/\0";
	}
	a=-1;
	while((a=workingdir.find("/",a+1))!=string::npos)
	{
		str=workingdir.substr(0,a);
		if (str!="\0") mkdir(str.c_str(),S_IRWXU | S_IRWXG | S_IROTH | S_IXOTH);
	}
#endif
}

/************************/
void TPDFReader::setpngcmyk(string pngfile)
/************************/
{
	pngfilecmyktorgb=pngfile;
}

/*
PDF reference :

white space :

0  Null (NUL)
9  Tab (HT)
10 Line feed (LF)
12 Form feed (FF)
13 Carriage return (CR)
32 Space (SP)
*/

/************************/
int TPDFReader::is_whitespace(char c)
/************************/
{
	return ((c==0)||(c==9)||(c==10)||(c==12)||(c==13)||(c==32))?1:0;
}

/*
PDF reference :

The delimiter characters (, ), <, >, [, ], {, }, /, and % (commentaire)
*/

/************************/
int TPDFReader::is_delimiter(char c)
/************************/
{
	return ((c=='(')||(c==')')||(c=='<')||(c=='>')||(c=='[')||(c==']')||(c=='{')||(c=='}')||(c=='/')||(c=='%'))?1:0;
}

/************************/
int TPDFReader::is_numeric(char c)
/************************/
{
	return ((c>='0')&&(c<='9'))?1:0;
}

/************************/
int TPDFReader::is_crlf(char c)
/************************/
{
	return ((c==10)||(c==13))?1:0;
}

/************************/
int TPDFReader::is_float(char c)
/************************/
{
	return (is_numeric(c)||(c=='.')||(c=='+')||(c=='-'))?1:0;
}

/************************/
int TPDFReader::is_octal(char c)
/************************/
{
	return ((c>='0')&&(c<='7'))?1:0;
}
/************************/
TPDFReader::objet *TPDFReader::newobjet()
/************************/
{
	objet *ret;
	ret=new(objet);
	ret->chaine="\0";
	ret->key="\0";
	ret->decimal=0;
	ret->diviseur=1;
	ret->entier=0;
	ret->signe=1;
	ret->type=OBJNULL;
	return ret;
}
/************************/
int TPDFReader::getversion()
/************************/
{
	return versionmajor*10+versionminor;
}

/************************/
float TPDFReader::getfloat(objet *obj)
/************************/
{
	return obj->signe*(obj->entier+obj->decimal/(obj->diviseur*1.0));
}
/************************/
TPDFReader::objet *TPDFReader::searchdico(objet *obj,string key,bool returnref)
/************************/
{
	objet *ret=0,*entry;
	obj->entries.gotobegin();
	while(entry=obj->entries.getnext())
	{
		if (entry->key==key)
		{
			ret=entry;
		}
	}
	if (!ret) ret=objnull;
	if ((!returnref)&&(ret->type==OBJREF)) ret=searchxref(ret->entier);
	return ret;
}

/************************/
TPDFReader::objet *TPDFReader::searchxref(int numero)
/************************/
{
	xref_elem *xelem;
	objet *ret=0;
	xreftree.gotobegin();
	while(xelem=xreftree.getnext())
	{
		if (xelem->numero==numero)
		{
			if (!xelem->obj)
			{
				xelem->obj=newobjet();
				load_obj(xelem->obj,xelem->file_pointer);
			}
			ret=xelem->obj;
		}
	}
	if (!ret) ret=objnull;
	return ret;
}

/************************/
void TPDFReader::load_xref(long pos)
/************************/
{
/*
structure du xref dans le PDF:

xref[0x0A]
0 4[0x0A]
0000000000 65535 f [0x0A]
0000001033 00000 n [0x0A]
0000000189 00000 n [0x0A]
0000001093 00000 n [0x0A]
    ^        ^   ^--- f ou n, f pour free (on l'ignore), n pour utilisé
    |        *------- un rapport avec le prochain objet libre, mais ca n'apporte rien d'utile ici
    *---------------- offset en octet de l'objet depuis le debut du fichier
le 0 4 signifie qu'on commence de l'objet 0 (qui est tjs libre car il designe le xref lui meme (vive l'optim !))
et qu'il y a 4 lignes dans le xref (designant les objets de 0 a 3)
*/
	int startobj,nbreobj;
	int a,b,c;
	char d;
	xref_elem *xelem;
	fseek(fileptr,pos+4,SEEK_SET);//+4 car on saute 'xref'
	fscanf(fileptr,"%d %d\r\n\0",&startobj,&nbreobj);
	for(a=startobj;a<startobj+nbreobj;a++)
	{
		fscanf(fileptr,"%d %d %c \r\n\0",&b,&c,&d);
		if (d=='n')
		{
			xelem=new (xref_elem);
			xelem->numero=a;
			xelem->file_pointer=b;
			xelem->generation=c;
			xelem->obj=0;
			xreftree.insert(xelem,-1,true);
		}
	}
}

/************************/
void TPDFReader::clear_xref()
/************************/
{
	xref_elem *xelem;
	xreftree.gotobegin();
	while(xelem=xreftree.getnext())
	{
		if (xelem->obj)
		{
			delete xelem->obj;
		}
		xelem->obj=0;
	}
}

/************************/
void TPDFReader::load_obj(objet *obj,long pos)
/************************/
{
	TCircBuffer circbuf(BUFSIZE);
	unsigned char printfbuf[BUFSIZE];
	string str;
	int a,b,c,d,ordrereco;
	objet *subobj,*subobj2,*entry;
	memobj *mobj;
	TList<memobj> pile;//pile d'etat, sert a decomposer les objets imbriqué, exemple dans le fichier <</key[<</hex<ABABAB>/str(tut)>>true]>> la pile contiendra,lorsqu'on est en debut de ABABAB 1 dico, 1 tableau, 1 dico, et 1 chaine hexa, lorsqu'on sera sur le true, la pile contiendra le 1er dico + le 1er tableau
	mobj=new (memobj);
	mobj->obj=obj;
	mobj->state=0;
	mobj->typeobj=OBJNULL;
	pile.insert(mobj,0,true);
	fseek(fileptr,pos,SEEK_SET);
	a=circbuf.dispo();
	a=fread(printfbuf,1,a,fileptr);
	if (a)
	{
		circbuf.write(printfbuf,a);
		if (circbuf.bufcomp("trailer\0"))
		{
			circbuf.skip(7);
		}
		if ((a=circbuf.find("obj\0"))>0)//4 0 obj par exemple
		{
			c=1;
			circbuf.readnoskip(printfbuf,a);
			for(b=0;(b<a)&&c;b++)
			{
				if (!(is_numeric(printfbuf[b])||(printfbuf[b]==32))) c=0;
				switch(c)
				{
				case 1:
					if (printfbuf[b]==32)
						c=2;
				break;
				case 2:
					if (is_numeric(printfbuf[b])) c=3;
				break;
				case 3:
					if (printfbuf[b]==32)
						c=4;
				break;
				default:
				break;
				}
			}
			if (c==4)
			{
				circbuf.skip(a+3);
			}
		}
	}
	do
	{
		a=circbuf.dispo();
		a=fread(printfbuf,1,a,fileptr);
		if (a)
			circbuf.write(printfbuf,a);//remplissage du buffer
		else
			if (circbuf.size()==0) mobj->typeobj=OBJEND;// on evite de rester bloquer si y a plus aucune info de dispo
		circbuf.readnoskip(printfbuf,10);
		ordrereco=0;
		if (circbuf.bufcomp("endobj\0"))
		{
			mobj->typeobj=OBJEND;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("startxref\0"))//cas special de l'objet trailer, il n'a pas de endobj
		{
			entry=newobjet();//un trailer est defini par un dictionnaire suivit par la definition "startxref", optimisons le tout en creant une entree supplementaire dans le dico !
			entry->key="startxref\0";
			mobj->obj->entries.insert(entry,-1,true);
			mobj->typeobj=OBJEND;//une fois la valeur chargée, on quitte l'objet
			mobj=new (memobj);//creation d'on objet pour recuperer la valeur du startxref
			mobj->obj=entry;
			mobj->state=0;
			mobj->typeobj=OBJNULL;
			pile.insert(mobj,0,true);
			circbuf.skip(9);
			ordrereco=1;
		}
		circbuf.readnoskip(printfbuf,1);
/*
PDF reference :

A dictionary is written as a sequence of key-value pairs enclosed in double angle brackets (<< >>).
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("<<\0"))
		{
			mobj->typeobj=OBJDICO;
			mobj->obj->type=OBJDICO;
			circbuf.skip(2);
			mobj->state=0;
			ordrereco=1;
		}
/*
PDF reference :

A hexadecimal string is written as a sequence of hexadecimal digits (0-9 and either A-F or a-f) enclosed within angle brackets (< and >):
<4E6F762073686D6F7A206B6120706F702E>
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("<\0"))
		{
			mobj->typeobj=OBJSTRH;
			mobj->obj->type=OBJSTR;
			circbuf.skip(1);
			mobj->state=0;
			ordrereco=1;
		}
/*
PDF reference :

An array is written as a sequence of objects enclosed in square brackets ([ and ]):
[ 549 3.14 false ( Ralph ) /SomeName ]
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("[\0"))
		{
			mobj->typeobj=OBJTAB;
			mobj->obj->type=OBJTAB;
			circbuf.skip(1);
			ordrereco=1;
		}
/*
PDF reference :

A literal string is written as an arbitrary number of characters enclosed in parentheses.
Any characters may appear in a string except unbalanced parentheses and the backslash
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("(\0"))
		{
			mobj->typeobj=OBJSTR;
			mobj->obj->type=OBJSTR;
			circbuf.skip(1);
			mobj->state=0;
			ordrereco=1;
		}
/*
PDF reference :

PDF provides boolean objects identified by the keywords true and false.
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("true\0"))
		{
			mobj->obj->type=OBJBOOL;
			mobj->obj->entier=1;
			circbuf.skip(4);
			if (pile.size()>1)
			{
				pile.remove(0);
				pile.gotobegin();
				mobj=pile.getnext();
			}
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("false\0"))
		{
			mobj->obj->type=OBJBOOL;
			mobj->obj->entier=0;
			circbuf.skip(5);
			if (pile.size()>1)
			{
				pile.remove(0);
				pile.gotobegin();
				mobj=pile.getnext();
			}
			ordrereco=1;
		}
/*
PDF reference :

A stream consists of a dictionary followed by zero or more bytes bracketed between the keywords stream and endstream:

dictionary
stream
	Zero or more bytes
endstream
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("stream\0"))
		{
			mobj->typeobj=OBJFLUX;
			circbuf.skip(6);
			circbuf.readnoskip(printfbuf,2);
			if (is_crlf(printfbuf[0]))// on saute le CRLF si il y est (normalement oui dans la spec, mais bon...)
			{
				circbuf.skip(1);
				if ((printfbuf[0]==13)&&(printfbuf[1]==10)) circbuf.skip(1);//je suis tombé sur un debut de stream 0A 0D, decalant tout le flux d'un octet, donc verif + precise (0A 0D n'existe pas, seul 0D 0A existe en saut de ligne)
			}
			ordrereco=1;
		}
/*
PDF reference :

A slash character (/) introduces a name.
*/
		if ((mobj->typeobj==OBJNULL)&&circbuf.bufcomp("/\0"))
		{
			circbuf.skip(1);
			mobj->typeobj=OBJNAME;
			mobj->obj->type=OBJNAME;
			ordrereco=1;
		}
/*
PDF reference :

The object can be referred to from elsewhere in the file by an indirect reference
consisting of the object number, the generation number, and the keyword R:
12 0 R
*/
		if ((mobj->typeobj==OBJNULL)&&((a=circbuf.find("R\0"))>0))
		{// on va chercher une reference valide du style 14 0 R composé de whitespace(optionnel), numerique, espace (32), numerique, espace (32) et 'R', la doc pdf est peu precise sur la souplesse de cette strucure
			c=1;
			circbuf.readnoskip(printfbuf,a);
			for(b=0;is_whitespace(printfbuf[b]);b++);
			mobj->obj->entier=0;
			mobj->obj->decimal=0;
			for(;(b<a)&&c;b++)
			{
				if (!(is_numeric(printfbuf[b])||(printfbuf[b]==32))) c=0;
				switch(c)
				{
				case 1:
					if (printfbuf[b]==32)
						c=2;
					else
						mobj->obj->entier=mobj->obj->entier*10+printfbuf[b]-'0';
				break;
				case 2:
					if (is_numeric(printfbuf[b])) c=3;
				break;
				case 3:
					if (printfbuf[b]==32)
						c=4;
					else
						mobj->obj->decimal=mobj->obj->decimal*10+printfbuf[b]-'0';
				break;
				case 4:
					if (printfbuf[b]!=32) c=0;
				break;
				default:
				break;
				}
			}
			if (c==4)
			{
				mobj->obj->type=OBJREF;
				circbuf.skip(a+1);
				if (pile.size()>1)
				{
					pile.remove(0);
					pile.gotobegin();
					mobj=pile.getnext();
				}
				ordrereco=1;
			}
		}
/*
PDF reference :

	An integer is written as one or more decimal digits optionally preceded by a sign:
123 43445 +17 -98 0

A real value is written as one or more decimal digits with an optional sign and a leading, trailing, or embedded period (decimal point):
34.5 -3.62 +123.6 4. -.002 0.0
*/
		circbuf.readnoskip(printfbuf,1);
		if ((mobj->typeobj==OBJNULL)&&is_float(printfbuf[0]))
		{
			mobj->obj->type=OBJINT;
			mobj->obj->entier=0;
			mobj->obj->decimal=0;
			mobj->obj->diviseur=1;
			mobj->obj->signe=1;
			while(is_float(printfbuf[0]))
			{
				if (printfbuf[0]=='.')
				{
					mobj->typeobj=OBJFLOAT;
					mobj->obj->type=OBJFLOAT;
				}
				if (printfbuf[0]=='-') mobj->obj->signe=-1;
				if (is_numeric(printfbuf[0]))
				{
					if(mobj->typeobj==OBJFLOAT)
					{
						mobj->obj->decimal=mobj->obj->decimal*10+printfbuf[0]-'0';
						mobj->obj->diviseur*=10;
					}
					else
						mobj->obj->entier=mobj->obj->entier*10+printfbuf[0]-'0';
				}
				circbuf.skip(1);
				circbuf.readnoskip(printfbuf,1);// on suppose que la taille du nombre inscrit est largement inferieur a la capacité du buffer, il fera sand doute au maximum une 20aine d'octets
			}
			if (pile.size()>1)
			{
				pile.remove(0);
				pile.gotobegin();
				mobj=pile.getnext();
			}
			ordrereco=1;
		}
		if ((!ordrereco)&&(mobj->typeobj==OBJNULL)) circbuf.skip(1);
/********* stream *********/
		if(mobj->typeobj==OBJFLUX)//stream binaire, stocké tel quel
		{
			if ((c=circbuf.find("endstream\0"))>0)
			{
				circbuf.read(printfbuf,c);
				mobj->obj->stream.write(printfbuf,mobj->obj->stream.size(),c);
				circbuf.skip(9);
				mobj->typeobj=OBJNULL;
			}
			else//soit le endstream n'a pas ete encore chargé, soit, pire des cas, il a ete coupé ex : 545"(é14-endstr
			{
				c=circbuf.read(printfbuf,circbuf.size()-8);// endstream = 9 caractere, pour ne pas le trouver dans pire des cas, on a "endstrea" a la fin du buffer (manque le "m") => longueur 8
				mobj->obj->stream.write(printfbuf,mobj->obj->stream.size(),c);
			}
		}
/********* chaine hex *********/
		if(mobj->typeobj==OBJSTRH)//chaine codé hexa
		{
/*
pdf reference, exemple de chaine hexa :

<901FA3>
is a 3-byte string consisting of the characters whose hexadecimal codes are 90, 1F, and A3, but
<901FA>
is a 3-byte string containing the characters whose hexadecimal codes are 90, 1F, and A0.
*/
			c=1;
			while(c)
			{
				if (circbuf.read(printfbuf,1))
				{
					if (printfbuf[0]=='>')
					{
						if (mobj->state==1) mobj->obj->chaine+=(char)d;
						if (pile.size()>1)
						{
							pile.remove(0);
							pile.gotobegin();
							mobj=pile.getnext();
						}
						else
							mobj->typeobj=OBJNULL;
						c=0;
					}
					if (mobj->state==1)
					{
						b=0;
						if ((printfbuf[0]>='0')&&(printfbuf[0]<='9')) { d+=printfbuf[0]-'0';b=1; }
						if ((printfbuf[0]>='a')&&(printfbuf[0]<='f')) { d+=printfbuf[0]-'a'+10;b=1; }
						if ((printfbuf[0]>='A')&&(printfbuf[0]<='F')) { d+=printfbuf[0]-'A'+10;b=1; }
						if (b)
						{
							mobj->state=2;
							mobj->obj->chaine+=(char)d;
						}
					}
					if (mobj->state==0)
					{
						b=0;
						if ((printfbuf[0]>='0')&&(printfbuf[0]<='9')) { d=(printfbuf[0]-'0')*16;b=1; }
						if ((printfbuf[0]>='a')&&(printfbuf[0]<='f')) { d=(printfbuf[0]-'a'+10)*16;b=1; }
						if ((printfbuf[0]>='A')&&(printfbuf[0]<='F')) { d=(printfbuf[0]-'A'+10)*16;b=1; }
						if (b) mobj->state=1;
					}
					if (mobj->state==2) mobj->state=0;
				}
				else
					c=0;
			}
		}
/********* nom *********/
		if(mobj->typeobj==OBJNAME)//un nom : /pouet
		{
			c=1;
			while(c)
			{
				if (circbuf.readnoskip(printfbuf,3)==3) // pour le #xx
				{
/*
PDF reference :

There can be no white-space characters between the slash and the first character in the name.
The name may include any regular characters, but not delimiter or white-space characters

/Name1
/A;Name_With-Various***Characters?

*/
					if (is_whitespace(printfbuf[0])||is_delimiter(printfbuf[0]))
					{
						c=0;
						if (pile.size()>1)
						{
							pile.remove(0);
							pile.gotobegin();
							mobj=pile.getnext();
						}
						else
							mobj->typeobj=OBJNULL;
					}
					else
					{
/*
PDF reference :

Beginning with PDF 1.2, any character except null (character code 0) may be included in a name
by writing its 2-digit hexadecimal code, preceded by the number sign character (#)

/paired#28#29parentheses => paired()parentheses
/The_Key_of_F#23_Minor => The_Key_of_F#_Minor
/A#42 => AB
*/
						circbuf.skip(1);
						if (printfbuf[0]=='#')
						{
							circbuf.skip(2);
							if ((printfbuf[1]>='0')&&(printfbuf[1]<='9')) printfbuf[0]=(printfbuf[1]-'0')*16;
							if ((printfbuf[1]>='a')&&(printfbuf[1]<='f')) printfbuf[0]=(printfbuf[1]-'a'+10)*16;
							if ((printfbuf[1]>='A')&&(printfbuf[1]<='F')) printfbuf[0]=(printfbuf[1]-'A'+10)*16;
							if ((printfbuf[2]>='0')&&(printfbuf[2]<='9')) printfbuf[0]+=printfbuf[2]-'0';
							if ((printfbuf[2]>='a')&&(printfbuf[2]<='f')) printfbuf[0]+=printfbuf[2]-'a'+10;
							if ((printfbuf[2]>='A')&&(printfbuf[2]<='F')) printfbuf[0]+=printfbuf[2]-'A'+10;
						}
						mobj->obj->chaine+=(char)printfbuf[0];
					}
				}
				else
					c=0;
			}
		}
/********* chaine *********/
		if(mobj->typeobj==OBJSTR)//chaine en clair
		{
			c=1;
			while(c)
			{
				if (circbuf.readnoskip(printfbuf,1))
				{
					b=0;
					if (printfbuf[0]==')')
					{
						if (mobj->state==0)
						{
							c=0;
							//circbuf.skip(1);//sera executé en bas de la boucle
							if (pile.size()>1)
							{
								pile.remove(0);
								pile.gotobegin();
								mobj=pile.getnext();
							}
							else
								mobj->typeobj=OBJNULL;
						}
						else
							mobj->state--;
					}
/*
pdf reference :

\n Line feed (LF)
\r Carriage return (CR)
\t Horizontal tab (HT)
\b Backspace (BS)
\f Form feed (FF)
\( Left parenthesis
\) Right parenthesis
\\ Backslash
\ddd Character code ddd (octal)
*/
					if (printfbuf[0]=='\\')
					{
						if (circbuf.readnoskip(printfbuf,4)==4)// l'octal /000 est le + critique
						{
							circbuf.skip(2);
							if (printfbuf[1]=='n') b=10;
							if (printfbuf[1]=='r') b=13;
							if (printfbuf[1]=='t') b=11;
							if (printfbuf[1]=='b') b=8;
							if (printfbuf[1]=='f') b=14;
							if (printfbuf[1]=='(') b='(';
							if (printfbuf[1]==')') b=')';
							if (printfbuf[1]=='\\') b='\\';
							if (is_octal(printfbuf[1])) // octal
							{
								b=printfbuf[1]-'0';
								if (is_octal(printfbuf[2]))
								{
									b=b*8+printfbuf[2]-'0';
									circbuf.skip(1);
									if (is_octal(printfbuf[3]))
									{
										b=b*8+printfbuf[3]-'0';
										circbuf.skip(1);
									}
								}
							}
/*
PDF reference :

The backslash and the end-of-line marker following it are not considered part of the string. For example:
( These \
two strings \
are the same . )
( These two strings are the same . )
*/
							if (is_crlf(printfbuf[1]))// \[0x0D][0x0A]
							{
								if (is_crlf(printfbuf[2])) circbuf.skip(1);// ca peut poser un bug mineur, si par le + pur des hasard la chaine serait 'toto\[0x0A][0x0A]tata' (autrement dit, continuité de la chaine suivit d'un retour a la ligne), qui devrait afficher normalement toto[0x0A]tata, mais ce programme affichera tototata
							}
							// les caracteres echapé n'ayant pas de definition (par exemple \m) seront ignorés, ca ne devrait normalement pas poser probleme
						}
						else
							c=0;
					}
					if (b)
						printfbuf[0]=b;
					else
					{
						circbuf.skip(1);
						if (printfbuf[0]=='(') mobj->state++;
					}
					mobj->obj->chaine+=(char)printfbuf[0];
				}
				else
					c=0;
			}
		}
/********* tableau *********/
		if (mobj->typeobj==OBJTAB)
		{
/*
An array object is a one-dimensional collection of objects arranged sequentially.
Unlike arrays in many other computer languages, PDF arrays may be heterogeneous;
that is, an arrays elements may be any combination of numbers, strings, dictionaries, or any other objects, including other arrays.

[ 549 3.14 false ( Ralph ) /SomeName ]
*/
			//recherche de la fin du tableau (]), si trouvé, il ne devrait y avoir QUE des white space entre la position courante et le tag ], sinon on a une nouvelle entree
			b=circbuf.find("]\0");
			if (b>=0)
			{
				c=1;
				circbuf.readnoskip(printfbuf,b);
				for(a=0;(a<b)&&c;a++)
					if (!is_whitespace(printfbuf[a])) c=0;
				if (c)//fin du tableau
				{
					circbuf.skip(b+1);
					if (pile.size()>1)
					{
						pile.remove(0);
						pile.gotobegin();
						mobj=pile.getnext();
					}
					else
						mobj->typeobj=OBJNULL;
				}
				else
					b=-1;
			}
			if (b==-1) // y a une nouvelle entree, on va laisser la boucle principale l'identifier
			{
				obj=newobjet();
				mobj->obj->entries.insert(obj,-1,true);
				mobj=new (memobj);
				mobj->obj=obj;
				mobj->state=0;
				mobj->typeobj=OBJNULL;
				pile.insert(mobj,0,true);
			}
		}
/********* dictionnaire *********/
		if (mobj->typeobj==OBJDICO)
		{
/*
PDF reference :
A dictionary object is an associative table containing pairs of objects, known as the dictionarys entries.
The first element of each entry is the key and the second element is the value.
The key must be a name.
The value can be any kind of object, including another dictionary.
*/
			switch (mobj->state)
			{
			case 0://recherche de la fin du dico (>>), si trouvé, il ne devrait y avoir QUE des white space entre la position courante et le tag >>, sinon on a une nouvelle entree
				b=circbuf.find(">>\0");
				if (b>=0)
				{
					c=1;
					circbuf.readnoskip(printfbuf,b);
					for(a=0;(a<b)&&c;a++)
						if (!is_whitespace(printfbuf[a])) c=0;
					if (c)//fin du dico
					{
						circbuf.skip(b+2);
						if (pile.size()>1)
						{
							pile.remove(0);
							pile.gotobegin();
							mobj=pile.getnext();
						}
						else
							mobj->typeobj=OBJNULL;
					}
					else
						b=-1;
				}
				if (b==-1) // y a une nouvelle entree, on va laisser la boucle principale l'identifier
				{
					entry=newobjet();
					mobj->obj->entries.insert(entry,-1,true);
					mobj->state=1;
					mobj=new (memobj);
					mobj->obj=entry;//c'est la clé, mais on va verifier si il sagit bien d'un nom (de plus faut travailler sur un objet)
					mobj->state=0;
					mobj->typeobj=OBJNULL;
					pile.insert(mobj,0,true);
				}
			break;
			case 1://clé chargé
				mobj->obj->entries.gotoend();
				entry=mobj->obj->entries.getnext();
				entry->key=entry->chaine;//logiquement l'objet "value" est du type "name" (qui est normalement le type de la clé)
				entry->type=OBJNULL;
				entry->chaine="\0";
				entry->entries.clear();
				mobj->state=0;
				mobj=new (memobj);
				mobj->obj=entry;//on rempile, pour la valeur ce coup ci (qui peut etre tout et n'importe quoi)
				mobj->state=0;
				mobj->typeobj=OBJNULL;
				pile.insert(mobj,0,true);
			break;
			default:
			break;
			}
		}
	}while(mobj->typeobj!=OBJEND);
//defiltrage/decompression/decodage(a completer...)
	if (obj->stream.size())
	{
		subobj=searchdico(obj,"Filter\0",false);
		switch (subobj->type)
		{
		case OBJNAME:
			subobj->entries.clear();
			subobj->entries.insert(subobj,-1,false);//on fait comme si c'etait dans un tableau avec 1 seule entree (qui est lui meme)
		case OBJTAB:
			subobj->entries.gotobegin();
			while(subobj2=subobj->entries.getnext())
			{
				switch (subobj2->type)
				{
				case OBJNAME:
/*
 ASCIIHexDecode  no  Decodes data encoded in an ASCII hexadecimal representation, reproducing the original binary data.
 ASCII85Decode   no  Decodes data encoded in an ASCII base-85 representation, reproducing the original binary data.
*LZWDecode       yes Decompresses data encoded using the LZW (Lempel-Ziv-Welch) adaptive compression method, reproducing the original text or binary data.
*FlateDecode     yes (PDF 1.2) Decompresses data encoded using the zlib/deflate compression method, reproducing the original text or binary data.
 RunLengthDecode no  Decompresses data encoded using a byte-oriented run-length encoding algorithm, reproducing the original text or binary data (typically monochrome image data, or any data that contains frequent long runs of a single byte value).
 CCITTFaxDecode  yes Decompresses data encoded using the CCITT facsimile standard, reproducing the original data (typically monochrome image data at 1 bit per pixel).
 JBIG2Decode     yes (PDF 1.4) Decompresses data encoded using the JBIG2 standard, reproducing the original monochrome (1 bit per pixel) image data (or an approximation of that data).
 DCTDecode       yes Decompresses data encoded using a DCT (discrete cosine transform) technique based on the JPEG standard, reproducing image sample data that approximates the original data.
 JPXDecode       no  (PDF 1.5) Decompresses data encoded using the wavelet-based JPEG2000 standard, reproducing the original image data.
 Crypt           yes (PDF 1.5) Decrypts data encrypted by a security handler, reproducing the original data as it was before encryption.
*/
					if (subobj2->chaine=="FlateDecode\0")
					{
						obj->stream=inflate(obj->stream.getptr());
					}
					if (subobj2->chaine=="LZWDecode\0")
					{
						obj->stream=LZWDecode(obj->stream.getptr());
					}
				break;
				}
			}
		break;
		}
	}
}

/************************/
void TPDFReader::build_strmobjs(objet *obj)
/************************/
{
	pdf_content *strmcontent;
	TDynBuffer *buf=&(obj->stream);
	int a,b,c,pos=0,ordrereco,deltoken,type=STREAMNULL;
	double d,e,f;
	string str,currentfontID;
	memobj *mobj;
	objet *obj2,*subobj,*subobj2,*subobj3,*entry;
	textstate *tstate;
	char printfbuf[BUFSIZE];
	graphicstate *gstate,*gstatesave;
	TList<graphicstate> graphicstack;//pile de graphicstate, l'empilage se fait sur les token "q" et le depilage sur "Q"
	TList<objet> pilelinear;//la pile lineaire va stocker tout les objets au fil du stream ( si le stream contient "0 Ts 100 Tz 0 Tr" notre pile aura en stock les 6 element, par ordre inverse, le Tr en premier)
	TList<memobj> pilehierar;//la pile hierarchique va fonctionner comme celle de load_obj
	mobj=new (memobj);
	mobj->obj=newobjet();
	mobj->state=0;
	mobj->typeobj=OBJNULL;
	pilehierar.insert(mobj,0,true);
	tstate=new (textstate);
	tstate->tmatrix.newdim(3,3);
	tstate->tmatrix.setidentity();
	tstate->tmatrixsecond.newdim(3,3);
	tstate->textleading=0;// TL text leading, donne la hauteur du saut de ligne
	tstate->textfontsize=1;// Tfs taille fonte donné par le token Tf
	gstate=new (graphicstate);
	gstate->gmatrix.newdim(3,3);
	gstate->gmatrix.setidentity();
	gstate->gmatrixsecond.newdim(3,3);
	gstate->clip=0;
	gstatesave=new (graphicstate);
	*gstatesave=*gstate;
	graphicstack.insert(gstatesave,0,true);
	currentfontID="\0";
	while(pos<buf->size())
	{
/********parser (tres ressemblant a load_obj)*********/
		ordrereco=0;
		if ((mobj->typeobj==OBJNULL)&&buf->bufcomp("true\0",pos))
		{
			mobj->obj->type=OBJBOOL;
			mobj->obj->entier=1;
			pos+=4;
			if(pilehierar.size()>1)
			{
				pilehierar.remove(0);
				mobj=pilehierar.get(0);
			}
			else
			{
				pilelinear.insert(mobj->obj,0,true);
				mobj->obj=newobjet();
				mobj->state=0;
				mobj->typeobj=OBJNULL;
			}
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&buf->bufcomp("false\0",pos))
		{
			mobj->obj->type=OBJBOOL;
			mobj->obj->entier=0;
			pos+=4;
			if(pilehierar.size()>1)
			{
				pilehierar.remove(0);
				mobj=pilehierar.get(0);
			}
			else
			{
				pilelinear.insert(mobj->obj,0,true);
				mobj->obj=newobjet();
				mobj->state=0;
				mobj->typeobj=OBJNULL;
			}
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&buf->bufcomp("<<\0",pos))
		{
			mobj->typeobj=OBJDICO;
			mobj->obj->type=OBJDICO;
			mobj->state=0;
			pos+=2;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(buf->getptr()[pos]=='('))
		{
			mobj->typeobj=OBJSTR;
			mobj->obj->type=OBJSTR;
			mobj->state=0;
			pos++;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(buf->getptr()[pos]=='<'))
		{
			mobj->typeobj=OBJSTRH;
			mobj->obj->type=OBJSTR;
			mobj->state=0;
			pos++;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(buf->getptr()[pos]=='['))
		{
			mobj->typeobj=OBJTAB;
			mobj->obj->type=OBJTAB;
			mobj->state=0;
			pos++;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&is_float(buf->getptr()[pos]))
		{
			mobj->obj->type=OBJINT;
			mobj->obj->entier=0;
			mobj->obj->decimal=0;
			mobj->obj->diviseur=1;
			mobj->obj->signe=1;
			while(is_float(buf->getptr()[pos]))
			{
				if (buf->getptr()[pos]=='.')
				{
					mobj->typeobj=OBJFLOAT;
					mobj->obj->type=OBJFLOAT;
				}
				if (buf->getptr()[pos]=='-') mobj->obj->signe=-1;
				if (is_numeric(buf->getptr()[pos]))
				{
					if(mobj->typeobj==OBJFLOAT)
					{
						mobj->obj->decimal=mobj->obj->decimal*10+buf->getptr()[pos]-'0';
						mobj->obj->diviseur*=10;
					}
					else
						mobj->obj->entier=mobj->obj->entier*10+buf->getptr()[pos]-'0';
				}
				pos++;
			}
			if(pilehierar.size()>1)
			{
				pilehierar.remove(0);
				mobj=pilehierar.get(0);
			}
			else
			{
				pilelinear.insert(mobj->obj,0,true);
				mobj->obj=newobjet();
				mobj->state=0;
				mobj->typeobj=OBJNULL;
			}
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(buf->getptr()[pos]=='/'))
		{
			pos++;
			mobj->typeobj=OBJNAME;
			mobj->obj->type=OBJNAME;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(!ordrereco)&&(!is_whitespace(buf->getptr()[pos])))
		{
			mobj->typeobj=OBJNAME;
			mobj->obj->type=OBJTOKEN;
			ordrereco=1;
		}
		if ((mobj->typeobj==OBJNULL)&&(!ordrereco))pos++;
		if(mobj->typeobj==OBJNAME)//un nom : /pouet
		{
			c=1;
			while(c)
			{
				if (is_whitespace(buf->getptr()[pos])||is_delimiter(buf->getptr()[pos]))
				{
					c=0;
					if(pilehierar.size()>1)
					{
						pilehierar.remove(0);
						mobj=pilehierar.get(0);
					}
					else
					{
						pilelinear.insert(mobj->obj,0,true);
						mobj->obj=newobjet();
						mobj->state=0;
						mobj->typeobj=OBJNULL;
					}
				}
				else
				{
					if (buf->getptr()[pos]=='#')
					{
						pos++;
						if ((buf->getptr()[pos]>='0')&&(buf->getptr()[pos]<='9')) b=(buf->getptr()[pos]-'0')*16;
						if ((buf->getptr()[pos]>='a')&&(buf->getptr()[pos]<='f')) b=(buf->getptr()[pos]-'a'+10)*16;
						if ((buf->getptr()[pos]>='A')&&(buf->getptr()[pos]<='F')) b=(buf->getptr()[pos]-'A'+10)*16;
						pos++;
						if ((buf->getptr()[pos]>='0')&&(buf->getptr()[pos]<='9')) b+=buf->getptr()[pos]-'0';
						if ((buf->getptr()[pos]>='a')&&(buf->getptr()[pos]<='f')) b+=buf->getptr()[pos]-'a'+10;
						if ((buf->getptr()[pos]>='A')&&(buf->getptr()[pos]<='F')) b+=buf->getptr()[pos]-'A'+10;
						pos++;
						mobj->obj->chaine+=(char)b;
					}
					else
					{
						mobj->obj->chaine+=buf->getptr()[pos];
						pos++;
					}
				}
			}
		}
		if (mobj->typeobj==OBJDICO)
		{
			switch (mobj->state)
			{
			case 0:
				b=buf->find(">>\0",pos);
				c=1;
				for(a=pos;(a<b)&&c;a++)
					if (!is_whitespace(buf->getptr()[a])) c=0;
				if (c)//fin du dico
				{
					pos=b+2;
					if(pilehierar.size()>1)
					{
						pilehierar.remove(0);
						mobj=pilehierar.get(0);
					}
					else
					{
						pilelinear.insert(mobj->obj,0,true);
						mobj->obj=newobjet();
						mobj->state=0;
						mobj->typeobj=OBJNULL;
					}
				}
				else // y a une nouvelle entree, on va laisser la boucle principale l'identifier
				{
					entry=newobjet();
					mobj->obj->entries.insert(entry,-1,true);
					mobj->state=1;
					mobj=new (memobj);
					mobj->obj=entry;//c'est la clé, mais on va verifier si il sagit bien d'un nom (de plus faut travailler sur un objet)
					mobj->state=0;
					mobj->typeobj=OBJNULL;
					pilehierar.insert(mobj,0,true);
				}
			break;
			case 1://clé chargé
				mobj->obj->entries.gotoend();
				entry=mobj->obj->entries.getnext();
				entry->key=entry->chaine;//logiquement l'objet "value" est du type "name" (qui est normalement le type de la clé)
				entry->type=OBJNULL;
				entry->chaine="\0";
				entry->entries.clear();
				mobj->state=0;
				mobj=new (memobj);
				mobj->obj=entry;//on rempile, pour la valeur ce coup ci (qui peut etre tout et n'importe quoi)
				mobj->state=0;
				mobj->typeobj=OBJNULL;
				pilehierar.insert(mobj,0,true);
			break;
			default:
			break;
			}
		}
		if (mobj->typeobj==OBJTAB)
		{
			b=buf->find("]\0",pos);
			c=1;
			for(a=pos;(a<b)&&c;a++)
				if (!is_whitespace(buf->getptr()[a])) c=0;
			if (c)//fin du tableau
			{
				pos=b+1;
				if(pilehierar.size()>1)
				{
						pilehierar.remove(0);
						mobj=pilehierar.get(0);
				}
				else
				{
					pilelinear.insert(mobj->obj,0,true);
					mobj->obj=newobjet();
					mobj->state=0;
					mobj->typeobj=OBJNULL;
				}
			}
			else// y a une nouvelle entree, on va laisser la boucle principale l'identifier
			{
				obj2=newobjet();
				mobj->obj->entries.insert(obj2,-1,true);
				mobj=new (memobj);
				mobj->obj=obj2;
				mobj->state=0;
				mobj->typeobj=OBJNULL;
				pilehierar.insert(mobj,0,true);
			}
		}
		if(mobj->typeobj==OBJSTRH)//chaine codé hexa
		{
			c=1;
			while(c)
			{
				if (buf->getptr()[pos]=='>')
				{
					if (mobj->state==1) mobj->obj->chaine+=(char)a;
				if(pilehierar.size()>1)
				{
						pilehierar.remove(0);
						mobj=pilehierar.get(0);
					}
					else
					{
						pilelinear.insert(mobj->obj,0,true);
						mobj->obj=newobjet();
						mobj->state=0;
						mobj->typeobj=OBJNULL;
					}
					c=0;
				}
				if (mobj->state==1)
				{
					b=0;
					if ((buf->getptr()[pos]>='0')&&(buf->getptr()[pos]<='9')) { a+=buf->getptr()[pos]-'0';b=1; }
					if ((buf->getptr()[pos]>='a')&&(buf->getptr()[pos]<='f')) { a+=buf->getptr()[pos]-'a'+10;b=1; }
					if ((buf->getptr()[pos]>='A')&&(buf->getptr()[pos]<='F')) { a+=buf->getptr()[pos]-'A'+10;b=1; }
					if (b)
					{
						mobj->state=2;
						mobj->obj->chaine+=(char)a;
					}
				}
				if (mobj->state==0)
				{
					b=0;
					if ((buf->getptr()[pos]>='0')&&(buf->getptr()[pos]<='9')) { a=(buf->getptr()[pos]-'0')*16;b=1; }
					if ((buf->getptr()[pos]>='a')&&(buf->getptr()[pos]<='f')) { a=(buf->getptr()[pos]-'a'+10)*16;b=1; }
					if ((buf->getptr()[pos]>='A')&&(buf->getptr()[pos]<='F')) { a=(buf->getptr()[pos]-'A'+10)*16;b=1; }
					if (b) mobj->state=1;
				}
				if (mobj->state==2) mobj->state=0;
				pos++;
			}
		}
		if(mobj->typeobj==OBJSTR)//chaine en clair
		{
			c=1;
			while(c)
			{
				switch(buf->getptr()[pos])
				{
				case ')':
					pos++;
					if (mobj->state==0)
					{
						c=0;
						if(pilehierar.size()>1)
						{
							pilehierar.remove(0);
							mobj=pilehierar.get(0);
						}
						else
						{
							pilelinear.insert(mobj->obj,0,true);
							mobj->obj=newobjet();
							mobj->state=0;
							mobj->typeobj=OBJNULL;
						}
					}
					else
						mobj->state--;
				break;
				case '(':
					pos++;
					mobj->state++;
				break;
				case '\\':
					pos++;
					switch(buf->getptr()[pos])
					{
					case 10:
					case 13:
						pos++;
						if (is_crlf(buf->getptr()[pos])) pos++;
					break;
					case 'n': mobj->obj->chaine+=(char)10; pos++; break;
					case 'r': mobj->obj->chaine+=(char)13; pos++; break;
					case 't': mobj->obj->chaine+=(char)11; pos++; break;
					case 'b': mobj->obj->chaine+=(char)8; pos++; break;
					case 'f': mobj->obj->chaine+=(char)14; pos++; break;
					case '(': mobj->obj->chaine+=(char)'('; pos++; break;
					case ')': mobj->obj->chaine+=(char)')'; pos++; break;
					case '\\': mobj->obj->chaine+=(char)'\\'; pos++; break;
					default:
						if (is_octal(buf->getptr()[pos]))
						{
							b=buf->getptr()[pos]-'0';
							pos++;
							if (is_octal(buf->getptr()[pos]))
							{
								b=b*8+buf->getptr()[pos]-'0';
								pos++;
								if (is_octal(buf->getptr()[pos]))
								{
									b=b*8+buf->getptr()[pos]-'0';
									pos++;
								}
							}
							mobj->obj->chaine+=(char)b;
						}
						else
							pos++;//caractere echapé non reconnu (ignoré)
					}
				break;
				default:
					mobj->obj->chaine+=buf->getptr()[pos];
					pos++;
				}
			}
		}
/*****analyse des objets*****/
		if (pilelinear.size()>0)
		{
			subobj=pilelinear.get(0);
//printf(" %s",subobj->chaine.c_str());
			deltoken=0;
/*			if ((type==STREAMNULL)&&(subobj->type==OBJTOKEN)&&(subobj->chaine=="BDC\0")) //aucune preuve que le BDC declenche un element graphique, on verra a la longue si cette hypothese fonctionne
			{
				type=STREAMGRAPHIC;
				pdf_i=new(pdf_img);
				pdf_i->matrix.newdim(3,3);
				pdf_i->matrix.setidentity();
				strmcontent=new (pdf_content);
				strmcontent->type=PDF_CONTENTIMG;
				strmcontent->data=pdf_i;
//				strmcontent->params.insert(textparam,-1);
				obj->contents.insert(strmcontent,-1);
				deltoken=3;
			}
			if ((type==STREAMNULL)&&(subobj->type==OBJTOKEN)&&(subobj->chaine=="BMC\0")) //idem pour le BMC, on suppose que ca declenche aussi un element graphique, que d'hypotheses, que d'hypotheses....
			{
				type=STREAMGRAPHIC;
				pdf_i=new(pdf_img);
				pdf_i->matrix.newdim(3,3);
				pdf_i->matrix.setidentity();
				strmcontent=new (pdf_content);
				strmcontent->type=PDF_CONTENTIMG;
				strmcontent->data=pdf_i;
//				strmcontent->params.insert(textparam,-1);
				obj->contents.insert(strmcontent,-1);
				deltoken=2;
			}*/
			if ((type==STREAMNULL)&&(subobj->type==OBJTOKEN)&&(subobj->chaine=="BT\0"))
			{
				type=STREAMTEXT;
				tstate->tmatrix.setidentity();
				tstate->textleading=0;
				tstate->textfontsize=1;
				strmcontent=new (pdf_content);
				strmcontent->type=PDF_CONTENTTEXT;
				strmcontent->datatxt.fonte=currentfontID;
				strmcontent->datatxt.taille=1;
				strmcontent->datatxt.x=0;
				strmcontent->datatxt.y=0;
				obj->contents.insert(strmcontent,-1,true);
				deltoken=1;
			}
			if (subobj->type==OBJTOKEN)
			{
/*				if (subobj->chaine=="EMC\0")// end marked content, on suppose que c'est la fin du graphisme
				{
					type=STREAMNULL;
					while(graphicstack.size()>1) graphicstack.remove(0);//on depile les etats precedent
					delete [] gstate;
					gstate=graphicstack.get(0);//reset de l'etat graphique
					deltoken=1;
				}
*/
				if (subobj->chaine=="ID\0")// ID bin data Begin the image data for an inline image object. (par chance les donnees sont APRES la balise, enfin qqchose a l'endroit dans ce bouzin)
				{
					do
					{
						while(is_whitespace(buf->getptr()[pos])) pos++;
						while(!is_whitespace(buf->getptr()[pos])) pos++;
						while(is_whitespace(buf->getptr()[pos])) pos++;
					}while(buf->find("EI\0",pos)!=pos);//pour le moment on vire ces donnees, meme si c'est un semblant d'image
					deltoken=1;
				}
				if (subobj->chaine=="q\0")// Save the current graphics state on the graphics state stack
				{
					gstatesave=new (graphicstate);
					*gstatesave=*gstate;
					graphicstack.insert(gstatesave,0,true);
					deltoken=1;
				}
				if (subobj->chaine=="Q\0")// Restore the graphics state by removing the most recently saved state from the stack and making it the current state
				{
					*gstate=*gstatesave;
					if (graphicstack.size()>1) graphicstack.remove(0);//on laisse le 1er etat dans la pile, pour garder toujours l'initialisation
					gstatesave=graphicstack.get(0);
					deltoken=1;
				}
				if (subobj->chaine=="cm\0")// a b c d e f cm Modify the current transformation matrix
				{
					gstate->gmatrixsecond.setidentity();
					gstate->gmatrixsecond.setval(0,0,getfloat(pilelinear.get(6)));
					gstate->gmatrixsecond.setval(1,0,getfloat(pilelinear.get(5)));
					gstate->gmatrixsecond.setval(0,1,getfloat(pilelinear.get(4)));
					gstate->gmatrixsecond.setval(1,1,getfloat(pilelinear.get(3)));
					gstate->gmatrixsecond.setval(0,2,getfloat(pilelinear.get(2)));
					gstate->gmatrixsecond.setval(1,2,getfloat(pilelinear.get(1)));
					gstate->gmatrix=gstate->gmatrixsecond*gstate->gmatrix;// multiplication ? ...
					deltoken=7;
				}
				if (subobj->chaine=="m\0")// x y m Begin a new subpath by moving the current point to coordinates (x, y)
				{
					gstate->path="m\0";//pas de +=, on efface donc le path precedent
					gstate->clip=0;
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=3;
				}
				if (subobj->chaine=="l\0")// x y l Append a straight line segment from the current point to the point (x, y)
				{
					gstate->path+=" l\0";
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=3;
				}
				if (subobj->chaine=="c\0")// x1 y1 x2 y2 x3 y3 c Append a cubic Bézier curve to the current path. The curve extends from the current point to the point (x3 , y3 ), using (x1 , y1 ) and (x2 , y2 ) as the Bézier control points
				{
					gstate->path+=" c\0";
					subobj2=pilelinear.get(6);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(5);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(4);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(3);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=7;
				}
				if (subobj->chaine=="v\0")// x2 y2 x3 y3 v Append a cubic Bézier curve to the current path. The curve extends from the current point to the point (x3 , y3 ), using the current point and (x2 , y2 ) as the Bézier control points
				{
					gstate->path+=" v\0";
					subobj2=pilelinear.get(4);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(3);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=5;
				}
				if (subobj->chaine=="y\0")// x1 y1 x3 y3 y Append a cubic Bézier curve to the current path. The curve extends from the current point to the point (x3 , y3 ), using (x1 , y1 ) and (x3 ,y3) as the Bézier control points
				{
					gstate->path+=" y\0";
					subobj2=pilelinear.get(4);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(3);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=5;
				}
				if (subobj->chaine=="re\0")// x y width height re Append a rectangle to the current path as a complete subpath, with lower-left corner (x, y) and dimensions width and height
				{
					gstate->path="re\0";//pas de +=, on efface donc le path precedent
					subobj2=pilelinear.get(4);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(3);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(2);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					subobj2=pilelinear.get(1);
					if (subobj2->signe==1)
						sprintf(printfbuf," %d.%d\0",subobj2->entier,subobj2->decimal);
					else
						sprintf(printfbuf," -%d.%d\0",subobj2->entier,subobj2->decimal);
					gstate->path+=printfbuf;
					deltoken=5;
				}
				if (subobj->chaine=="W\0")// W Modify the current clipping path by intersecting it with the current path,
				{
					gstate->clip=1;//on abuse ici car on ne fait pas l'intersection comme c'est specifié, cependant les pdf vu n'ont pas de structures complexes, et seul un unique path est utilisé
					deltoken=1;
				}
				if (subobj->chaine=="W*\0")// W* Modify the current clipping path by intersecting it with the current path,
				{
					gstate->clip=1;
					deltoken=1;
				}
				if (subobj->chaine=="s\0")// s Close and stroke the path.
				{
					gstate->path="";//c'est du dessin, ca ne nous interesse pas
					deltoken=1;
				}
				if (subobj->chaine=="f\0")// f Fill the path
				{
					gstate->path="";
					deltoken=1;
				}
				if (subobj->chaine=="f*\0")// f Fill the path
				{
					gstate->path="";
					deltoken=1;
				}
				if (subobj->chaine=="B\0")// B Fill and then stroke the path
				{
					gstate->path="";
					deltoken=1;
				}
				if (subobj->chaine=="B*\0")// B* Fill and then stroke the path
				{
					gstate->path="";
					deltoken=1;
				}

				if (subobj->chaine=="b\0")// b Close, fill, and then stroke the path
				{
					gstate->path="";
					deltoken=1;
				}
				if (subobj->chaine=="b*\0")// b* Close, fill, and then stroke the path
				{
					gstate->path="";
					deltoken=1;
				}
				if (subobj->chaine=="Do\0")// name Do Paint the specified XObject. (que l'on considere pour le moment a des images jpeg)
				{
					strmcontent=new (pdf_content);
					strmcontent->type=PDF_CONTENTIMG;
					strmcontent->dataimg.matrix=gstate->gmatrix;
/*
j'analyse la matrice pour y donner un peu plus de sens
on peut la decomposer suivant un zoom + rotation de l'axe x, zoom + rotation de l'axe y, et d'un offset
|  Rx*cos(Ax) Rx*sin(Ax) 0 |
| -Ry*sin(Ay) Ry*cos(Ay) 0 |
|     X          Y       1 |

*/
					strmcontent->dataimg.x=gstate->gmatrix.getval(0,2);
					strmcontent->dataimg.y=gstate->gmatrix.getval(1,2);
					d=gstate->gmatrix.getval(0,0);
					e=gstate->gmatrix.getval(1,0);
					f=sqrt(d*d+e*e);//Rx
					strmcontent->dataimg.w=f;
					if(f)
					{
						strmcontent->dataimg.rotx=acos(d/f);//Ax en radian
						if (e<0) strmcontent->dataimg.rotx=2*M_PI-strmcontent->dataimg.rotx;
					}
					else
						strmcontent->dataimg.rotx=0;
					d=gstate->gmatrix.getval(0,1);
					e=gstate->gmatrix.getval(1,1);
					f=sqrt(d*d+e*e);//Ry
					strmcontent->dataimg.h=f;
					if(f)
					{
						strmcontent->dataimg.roty=acos(e/f);//Ay en radian
						if (d>0) strmcontent->dataimg.roty=2*M_PI-strmcontent->dataimg.roty;
					}
					else
						strmcontent->dataimg.roty=0;
					subobj2=(objet *)pilelinear.get(1);
					strmcontent->dataimg.url=subobj2->chaine;// il n'y a que la reference a l'objet pour le moment, faudra fouiller le dico associé pour connaitre la "vrai url" (dans getpage)
					if (gstate->clip) strmcontent->dataimg.clip=gstate->path;
					obj->contents.insert(strmcontent,-1,true);
					deltoken=2;
				}
			}
			if ((type==STREAMTEXT)&&(subobj->type==OBJTOKEN))
			{
				if (subobj->chaine=="ET\0")// end text
				{
					type=STREAMNULL;
					deltoken=1;
				}
				if (subobj->chaine=="Tj\0")// (aaaa)Tj
				{
					subobj2=pilelinear.get(1);
					strmcontent->datatxt.texte+=subobj2->chaine;
					deltoken=2;
				}
				if (subobj->chaine=="'\0")// (aaaa)' Move to the next line and show a text string.
				{
/*
This operator has the same effect as the code
T*
(aaaa) Tj
*/
					tstate->tmatrixsecond.setidentity();
					tstate->tmatrixsecond.setval(1,2,tstate->textleading);
					tstate->tmatrix=tstate->tmatrixsecond*tstate->tmatrix;
					subobj2=pilelinear.get(1);
					if (strmcontent->datatxt.texte.size()==0)//chaine vide, on peut se permettre de toucher le x y au lieu de tricher
					{
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					}
					else
						strmcontent->datatxt.texte+="\n\0";
					strmcontent->datatxt.texte+=subobj2->chaine;
					deltoken=2;
				}
				if (subobj->chaine=="\"\0")// aw ac (aaaa) " Move to the next line and show a text string, using aw as the word spacing and acas the character spacing
				{
					tstate->tmatrixsecond.setidentity();
					tstate->tmatrixsecond.setval(1,2,tstate->textleading);
					tstate->tmatrix=tstate->tmatrixsecond*tstate->tmatrix;
					subobj2=pilelinear.get(1);
					if (strmcontent->datatxt.texte.size()==0)//chaine vide, on peut se permettre de toucher le x y au lieu de tricher
					{
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					}
					else
						strmcontent->datatxt.texte+="\n\0";
					strmcontent->datatxt.texte+=subobj2->chaine;
					deltoken=4;
				}
				if (subobj->chaine=="T*\0")// T* Move to the start of the next line.
				{
/*
This operator has the same effect as the following code:
0 tl Td
where tl is the current leading parameter in the text state.
*/
					tstate->tmatrixsecond.setidentity();
					tstate->tmatrixsecond.setval(1,2,tstate->textleading);
					tstate->tmatrix=tstate->tmatrixsecond*tstate->tmatrix;
					if (strmcontent->datatxt.texte.size()==0)//chaine vide, on peut se permettre de toucher le x y au lieu de tricher
					{
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					}
					else
						strmcontent->datatxt.texte+="\n\0";
					deltoken=1;
				}
				if (subobj->chaine=="TD\0")// tx ty TD Move to the start of the next line.
				{
/*
This operator has the same effect as the following code:
-ty TL
tx ty Td
*/
					tstate->tmatrixsecond.setidentity();
					tstate->tmatrixsecond.setval(0,2,getfloat(pilelinear.get(2)));
					tstate->tmatrixsecond.setval(1,2,getfloat(pilelinear.get(1)));
					tstate->tmatrix=tstate->tmatrixsecond*tstate->tmatrix;
					tstate->textleading=-getfloat(pilelinear.get(1));
					if (strmcontent->datatxt.texte.size()==0)//chaine vide, on peut se permettre de toucher le x y au lieu de tricher
					{
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					}
					else
						if ((tstate->tmatrixsecond.getval(1,2)>10)||(tstate->tmatrixsecond.getval(1,2)<-10)) strmcontent->datatxt.texte+="\n\0";//patch sur des Td qui bougent uniquement sur x, 0 sur y, dans ce cas on ne met pas le retour de ligne (encore un abus, mais moins bourin)
					deltoken=3;
				}
				if (subobj->chaine=="TL\0")// tl TL Set the text leading
				{
					tstate->textleading=-getfloat(pilelinear.get(1));
					deltoken=2;
				}
				if (subobj->chaine=="Td\0")// tx ty Td Move to the start of the next line.
				{
/*
     |  1  0  0 |
	Tm=|  0  1  0 |*Tm (produit de matrice)
	   | tx ty  1 |

*/
					tstate->tmatrixsecond.setidentity();
					tstate->tmatrixsecond.setval(0,2,getfloat(pilelinear.get(2)));
					tstate->tmatrixsecond.setval(1,2,getfloat(pilelinear.get(1)));
					tstate->tmatrix=tstate->tmatrixsecond*tstate->tmatrix;
					if (strmcontent->datatxt.texte.size()==0)//chaine vide, on peut se permettre de toucher le x y au lieu de tricher
					{
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					}
					else
						if ((tstate->tmatrixsecond.getval(1,2)>10)||(tstate->tmatrixsecond.getval(1,2)<-10)) strmcontent->datatxt.texte+="\n\0";//patch sur des Td qui bougent uniquement sur x, 0 sur y, dans ce cas on ne met pas le retour de ligne (encore un abus, mais moins bourin)
					deltoken=3;
				}
				if (subobj->chaine=="TJ\0")//[10(aa)50(aaa)30(aaa)]TJ
				{
					subobj2=pilelinear.get(1);
					subobj2->entries.gotobegin();
					str="\0";
					while(subobj3=subobj2->entries.getnext())
						if (subobj3->type==OBJSTR) str+=subobj3->chaine;
/*
						if (subobj3->type==OBJSTR)
						{
							if (str.length()>0) str+=" \0";//on considere le numero entre les chaines comme etant une espace fixe, ca evitequelesmots soient collé, mais ou vre la poss ibilité d'inser er des espaces en trop
							str+=subobj3->chaine;
						}
*/
					strmcontent->datatxt.texte+=str;
					deltoken=2;
				}
				if (subobj->chaine=="Tf\0")// /F0 12 Tf nom de la fonte + taille
				{
					if (strmcontent->datatxt.texte.size()>0)//juste pour eviter des chaines nulles, en particulier sur la 1ere matrice
					{
						strmcontent=new (pdf_content);
						strmcontent->type=PDF_CONTENTTEXT;
						strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
						strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
						obj->contents.insert(strmcontent,-1,true);
					}
					strmcontent->datatxt.fonte=pilelinear.get(2)->chaine;
					currentfontID=strmcontent->datatxt.fonte;
					tstate->textfontsize=getfloat(pilelinear.get(1));
					strmcontent->datatxt.taille=tstate->tmatrix.getval(1,1)*tstate->textfontsize;// gros abus sur cette ligne, je considere que le texte est toujours orienté horizontalement de gauche a droite (pas de rotation), et pas d'etirement (zoom horizontal a 100%), ce qui correspond a a=d et b=c=0
					deltoken=3;
				}
				if (subobj->chaine=="Tm\0")// a b c d e f Tm text matrix
				{
					if (strmcontent->datatxt.texte.size()>0)//juste pour eviter des chaines nulles, en particulier sur la 1ere matrice
					{
						strmcontent=new (pdf_content);
						strmcontent->type=PDF_CONTENTTEXT;
						strmcontent->datatxt.fonte=currentfontID;
						obj->contents.insert(strmcontent,-1,true);
					}
/*
 PDF reference :

     | a b 0 |
	Tm=| c d 0 |
	   | e f 1 |

avec le vecteur en ligne [ x y 1 ], Tm permet les zoom, deplacement, rotation et deformation du texte
par calcul on remarque que si b et c sont a 0 :
a est le zoom horizontal
d est le zoom vertical (qui peut etre assimilé a la taille de fonte)
e est le deplacement horizontal
f est le deplacement vertical

b et c n'ont pas de signification directe, puisque utlisé pour la rotation et deformation
*/
					tstate->tmatrix.setval(0,0,getfloat(pilelinear.get(6)));
					tstate->tmatrix.setval(1,0,getfloat(pilelinear.get(5)));
					tstate->tmatrix.setval(0,1,getfloat(pilelinear.get(4)));
					tstate->tmatrix.setval(1,1,getfloat(pilelinear.get(3)));
					tstate->tmatrix.setval(0,2,getfloat(pilelinear.get(2)));
					tstate->tmatrix.setval(1,2,getfloat(pilelinear.get(1)));
					strmcontent->datatxt.x=tstate->tmatrix.getval(0,2);
					strmcontent->datatxt.y=tstate->tmatrix.getval(1,2);
					strmcontent->datatxt.taille=tstate->tmatrix.getval(1,1)*tstate->textfontsize;// gros abus sur cette ligne, je considere que le texte est toujours orienté horizontalement de gauche a droite (pas de rotation), et pas d'etirement (zoom horizontal a 100%), ce qui correspond a a=d et b=c=0
					deltoken=7;
				}
			}
			for(a=0;a<deltoken;a++)
				pilelinear.remove(0);
		}
	}
}

/************************/
int TPDFReader::openfile(string filename)
/************************/
{
	unsigned char buf[BUFSIZE];
	int ret=0,a,b;
	long filepos;
	TCircBuffer circbuf;
	objet *obj;
pdffilename=filename;
	fileptr= fopen(filename.c_str(),"rb\0");
	if (fileptr)
	{
		a=fread(buf,1,BUFSIZE,fileptr);
		circbuf.write(buf,a);
		if (circbuf.bufcomp("%PDF-\0"))//signature du PDF
		{
			circbuf.skip(a);//vidage
			versionmajor=buf[5]-'0';
			versionminor=buf[7]-'0';
			//on va chercher l'objet trailer a la fin du fichier (ils ont l'esprit tordu chez adobe ...)
			fseek(fileptr,-1*BUFSIZE,SEEK_END);
			filepos=ftell(fileptr);
			a=fread(buf,1,BUFSIZE,fileptr);
			circbuf.write(buf,a);
			b=circbuf.find("trailer\0");
			if (b>=0)
			{
				load_obj(&trailer,filepos+b);
				obj=searchdico(&trailer,"Encrypt\0",true);
				if (obj->type!=OBJNULL)//cryptage detecté !
					ret=4;
				else
				{
					obj=searchdico(&trailer,"startxref\0",false);
					if (obj->type==OBJINT)
						load_xref(obj->entier);
					else
						ret=5;
				}
			}
			else
				ret=3;//objet trailer non trouvé
		}
		else
			ret=2;//signature non trouvé, ce n'est probablement pas un PDF
	}
	else
		ret=1;//erreur d'ouverture de fichier
	if (ret) closefile();
	return ret;
}

/************************/
void TPDFReader::printspaces(int nbre)
/************************/
{
	int a;
	for(a=0;a<nbre;a++) printf("  \0");
}

/************************/
void TPDFReader::printobj(objet *obj,int decalage)
/************************/
{
	objet *subobj,*entry;
	FILE *stout;
	string str;
	if (fileptr)//verif si le pdf chargé est valide (avec donc le trailer et xref chargé)
	{
		printspaces(decalage);
		switch(obj->type)
		{
		case OBJNULL:
			printf("objet null !\n\0");
		break;
		case  OBJBOOL:
			if (obj->entier)
				printf("bool : true\n\0");
			else
				printf("bool : false\n\0");
		break;
		case  OBJINT:
			printf("entier : %d\n\0",obj->entier);
		break;
		case  OBJFLOAT:
			printf("float : %f\n\0",getfloat(obj));
		break;
		case  OBJSTR:
			printf("chaine : %s\n\0",obj->chaine.c_str());
		break;
		case  OBJNAME:
			printf("name : /%s\n\0",obj->chaine.c_str());
		break;
		case  OBJTOKEN:
			printf("token : %s\n\0",obj->chaine.c_str());
		break;
		case  OBJREF:
			printf("indirection : %d %d R\n\0",obj->entier,obj->decimal);
		break;
		case  OBJTAB:
			printf("[\n\0");
			obj->entries.gotobegin();
			while(subobj=obj->entries.getnext())
			{
				printobj(subobj,decalage+1);
			}
			printspaces(decalage);
			printf("]\n\0");
		break;
		case  OBJDICO:
			printf("<<\n\0");
			obj->entries.gotobegin();
			while(entry=obj->entries.getnext())
			{
				printspaces(decalage);
				printf("/%s\n\0",entry->key.c_str());
				printobj(entry,decalage+1);
			}
			printspaces(decalage);
			printf(">>\n\0");
		break;
		}
		if(obj->stream.size())
		{
			printspaces(decalage);
			printf("cet objet possede un flux, sortie sur fichier\n\0");
			str=workingdir;
			str+="stream.bin\0";
			stout=fopen(str.c_str(),"wb");
			fwrite(obj->stream.getptr(),1,obj->stream.size(),stout);
			fclose(stout);
		}
	}
}

/************************/
void TPDFReader::printtrailer()
/************************/
{
	printobj(&trailer,0);
}

/************************/
void TPDFReader::showobj(int num)
/************************/
{
	objet *obj;
	obj=searchxref(num);
	printobj(obj,0);
}

/************************/
void TPDFReader::getinfo()
/************************/
{
	objet *obj,*subobj;
	obj=searchdico(&trailer,"Info\0",false);
	subobj=searchdico(obj,"subject\0",true);
	if (subobj->type==OBJSTR) printf("sujet : %s\n\0",subobj->chaine.c_str());
	subobj=searchdico(obj,"title\0",true);
	if (subobj->type==OBJSTR) printf("titre : %s\n\0",subobj->chaine.c_str());
	subobj=searchdico(obj,"author\0",true);
	if (subobj->type==OBJSTR) printf("auteur : %s\n\0",subobj->chaine.c_str());
}

/************************/
pdf_structure *TPDFReader::getstructure()
/************************/
{
	TDynBuffer dynbuf(BUFSIZE+1);
	objet *obj;
	int a,b,c;
	pdf_structure *s;
	s=new(pdf_structure);
	s->nbrepages=0;
	obj=searchdico(&trailer,"Root\0",false);
	dynbuf.write(dynbuf.getptr(),BUFSIZE,1);//juste pour positionner la taille interne, puisqu'on ecrit directement dans dynbuf sans passer par son write (le fread)
	if (obj->type==OBJNULL) // on a apparament un fichier linearisé, par tests empiriques que j'ai pu faire, il n'y a au maximum que 2 xref (et donc 2 trailer, le second etant celui qui a le root), on va trouver le second
	{
		obj=searchdico(&trailer,"startxref\0",false);
		fseek(fileptr,obj->entier,SEEK_SET);
		a=obj->entier;
		c=0;
		b=-1;
		do
		{
			a+=c;
			c=fread(dynbuf.getptr(),1,BUFSIZE,fileptr);
		}while(((b=dynbuf.find("trailer\0",0))<0)&&(c==BUFSIZE));
		if (b>=0)//2eme trailer trouvé, le 1er etant sans interet, on l'ecrase avec le second
		{
			trailer.chaine="\0";
			trailer.decimal=0;
			trailer.diviseur=1;
			trailer.entier=0;
			trailer.entries.clear();
			trailer.signe=1;
			trailer.stream.clear();
			trailer.contents.clear();
			trailer.type=OBJNULL;
			load_obj(&trailer,a+b);
			obj=searchdico(&trailer,"Prev\0",false);
			if (obj->type==OBJINT) load_xref(obj->entier);// le 2eme xref "precedent" (souvent a la fin du fichier...) devra etre ajouté a la table en cours
			obj=searchdico(&trailer,"Root\0",false);// logiquement le root devrait y etre ce coup ci...
			obj=searchdico(obj,"Pages\0",false);
			obj=searchdico(obj,"Count\0",false);
			if (obj->type==OBJINT) s->nbrepages=obj->entier;
		}
	}
	else
	{
		obj=searchdico(obj,"Pages\0",false);
		obj=searchdico(obj,"Count\0",false);
		if (obj->type==OBJINT) s->nbrepages=obj->entier;
	}
	return s;
}

/************************/
void TPDFReader::buildcmap(string name,charmaping *cmap)
/************************/
{
	int *table,a;
	chartrans_elem *cmap_elem;
	string str;
	TEncodeTable encotable;
	if (name=="Identity-H\0")
		cmap->is16bits=true;
	else
	{
		cmap->is16bits=false;
		if (table=encotable.gettable(name))
		{
			for(a=32;a<256;a++)
			{
				cmap_elem=new chartrans_elem;
				cmap_elem->from=(char)a;
				str=(char)((table[a]&(0xFF00))>>8);
				str+=(char)(table[a]&(0xFF));
				cmap_elem->to=unicode_2_utf8(str);
				cmap->chartranslate.insert(cmap_elem,-1,true);
			}
		}
	}
}

/************************/
void TPDFReader::builddifferencecmap(objet *obj,charmaping *cmap)
/************************/
{
/*
	obj est un tableau dans lequel il y a 1 ou plusieurs sequence du pattern : (entier nom nom nom ...)
	l'entier est le code pdf correspondant au nom suivant
	le nom est le nom du glyphe selon la description Adobe (voir glyphlist.h)

	<< /Differences  [ 31 /fi /ff /fa 45 /referencemark 69 /AEacute ] >>

	ff sera en 32 et fa en 33
*/
	objet *subobj;
	chartrans_elem *cmap_elem;
	int elem_found,currentcode;
	TGlyphList glyphlist;
	string currentcodestr;
	if (obj->type==OBJTAB)
	{
		obj->entries.gotobegin();
		while(subobj=obj->entries.getnext())
		{
			switch(subobj->type)
			{
			case OBJINT:
				currentcode=subobj->entier;
			break;
			case OBJNAME:
				cmap->chartranslate.gotobegin();
				elem_found=0;
				currentcodestr=(char)(currentcode&255);
				if (currentcode>255) currentcodestr+=(char)((currentcode&0xFF00)>>8);
				while(cmap_elem=cmap->chartranslate.getnext())
				{
					if (cmap_elem->from==currentcodestr)
					{
						elem_found=1;
						cmap_elem->to=unicode_2_utf8(glyphlist.search(subobj->chaine));
					}
				}
				if (!elem_found)
				{
					cmap_elem=new chartrans_elem;
					cmap_elem->from=currentcodestr;
					cmap_elem->to=unicode_2_utf8(glyphlist.search(subobj->chaine));
					cmap->chartranslate.insert(cmap_elem,-1,true);
				}
				currentcode++;
			break;
			default:
			break;
			}
		}
	}
}

/************************/
void TPDFReader::extractcmap(objet *obj,charmaping *cmap)
/************************/
{
	int a,b,pos,pos2,pos3,from,to;
	unsigned char *c;
	chartrans_elem *cmap_elem;
	string str;
/*
la cmap (character maping) peut aussi comporter des ensembles de caracteres de substitutions pour mapper x fois le meme caracteres, ou pour mapper des caracteres consecutifs
ces ensembles sont encadrés par beginbfrange et endbfrange

ex:
2 beginbfrange
<0000> <005E> <0020>
<005F> <0061> [ <00660066> <00660069> <00660066006C> ]
endbfrange

de 0x00 a 0x5E, tout les caracteres seront remplacé par 0x20
le 0x5F par 0x00660066
le 0x60 par 0x00660069
le 0x61 par 0x00660066006C
*/
	if (obj->stream.size()&&((pos=obj->stream.find("beginbfrange\0",0))>=0))
	{
		pos+=12;
		pos2=obj->stream.find("endbfrange\0",pos);
		pos=obj->stream.find("<\0",pos);
		c=obj->stream.getptr();
		while((pos>=0)&&(pos<pos2))
		{
			pos++;
			from=0;
			while((c[pos]!='>')&&(pos<obj->stream.size()))
			{
				if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
				if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
				if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
				pos++;
				if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
				if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
				if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
				pos++;
				from=(from<<8)+a;
			}
			pos=obj->stream.find("<\0",pos);
			pos++;
			to=0;
			while((c[pos]!='>')&&(pos<obj->stream.size()))
			{
				if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
				if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
				if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
				pos++;
				if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
				if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
				if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
				pos++;
				to=(to<<8)+a;
			}
			pos++;
			pos3=obj->stream.find("[\0",pos);
			pos=obj->stream.find("<\0",pos);
			if ((pos3>=0)&&(pos3<pos)) //structure en [ <> <> <> <> ] 1 chaine par remplacement
			{
				for (b=from;b<=to;b++)
				{
					pos++;
					str="\0";
					while((c[pos]!='>')&&(pos<obj->stream.size()))
					{
						if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
						if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
						if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
						pos++;
						if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
						if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
						if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
						pos++;
						str+=(char)a;
					}
					pos++;
					pos=obj->stream.find("<\0",pos);
					str=unicode_2_utf8(str);//traduction a la volé en utf8, le remplacement sera + simple
					cmap_elem=new (chartrans_elem);
					cmap_elem->from=(char)((b&0xFF00)>>8);
					cmap_elem->from+=(char)(b&0x00FF);
					cmap_elem->to=str;
					cmap->chartranslate.insert(cmap_elem,-1,true);
				}
			}
			else //structure en <> la meme chaine pour tous les remplacements
			{
			pos++;
				str="\0";
				while((c[pos]!='>')&&(pos<obj->stream.size()))
				{
					if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
					if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
					if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
					pos++;
					if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
					if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
					if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
					pos++;
				}
				pos++;
				pos=obj->stream.find("<\0",pos);
				for (b=from;b<=to;b++)
				{
					cmap_elem=new (chartrans_elem);
					cmap_elem->from=(char)((b&0xFF00)>>8);
					cmap_elem->from+=(char)(b&0x00FF);
					str=(char)(((b-from+a)&0xFF00)>>8);
					str+=(char)(((b-from+a)&0x00FF));
					str=unicode_2_utf8(str);//traduction a la volé en utf8, le remplacement sera + simple
					cmap_elem->to=str;
					cmap->chartranslate.insert(cmap_elem,-1,true);
				}
			}
		}
	}
/*
la cmap (character maping) se compose de tuples "code pdf" de taille variable -> unicode (16bits a priori)
encadré par les token beginbfchar et endbfchar

ex:
5 beginbfchar
<1F> <00A4>
<20> <0020>
<21> <0021>
<26> <0026>
<2E> <002E>
endbfchar
*/
	if (obj->stream.size()&&((pos=obj->stream.find("beginbfchar\0",0))>=0))
	{
		pos+=11;
		pos2=obj->stream.find("endbfchar\0",pos);
		pos=obj->stream.find("<\0",pos);
		c=obj->stream.getptr();
		while((pos>=0)&&(pos<pos2))
		{
			cmap_elem=new (chartrans_elem);
			pos++;
			while((c[pos]!='>')&&(pos<obj->stream.size()))
			{
				if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
				if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
				if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
				pos++;
				if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
				if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
				if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
				pos++;
				cmap_elem->from+=(char)a;
			}
			pos=obj->stream.find("<\0",pos);
			pos++;
			b=0;
			while((c[pos]!='>')&&(pos<obj->stream.size()))
			{
				if((c[pos]>='0')&&(c[pos]<='9')) a=(c[pos]-'0')<<4;
				if((c[pos]>='A')&&(c[pos]<='F')) a=(c[pos]-'A'+10)<<4;
				if((c[pos]>='a')&&(c[pos]<='f')) a=(c[pos]-'f'+10)<<4;
				pos++;
				if((c[pos]>='0')&&(c[pos]<='9')) a+=(c[pos]-'0');
				if((c[pos]>='A')&&(c[pos]<='F')) a+=(c[pos]-'A'+10);
				if((c[pos]>='a')&&(c[pos]<='f')) a+=(c[pos]-'f'+10);
				pos++;
				cmap_elem->to+=(char)a;
				b=b*256+a;
			}
			cmap_elem->to=unicode_2_utf8(cmap_elem->to);//traduction a la volé en utf8, le remplacement sera + simple
			if (b>=32)
				cmap->chartranslate.insert(cmap_elem,-1,true);
			else
				delete cmap_elem;
			pos=obj->stream.find("<\0",pos);
		}
	}
}

/************************/
string TPDFReader::cmaptranslate(string str,charmaping *cmap)
/************************/
{
	chartrans_elem *cmap_elem;
	int a;
	unsigned char c;
	string ret;
	while(str.length()>0)
	{
		a=0;
		cmap->chartranslate.gotobegin();
		while(cmap_elem=cmap->chartranslate.getnext())
		{
			if (str.compare(0,cmap_elem->from.length(),cmap_elem->from)==0)
			{
				a=1;
				ret+=cmap_elem->to;
				str=str.substr(cmap_elem->from.length());
			}
		}
		if(!a)
		{
			if (cmap->is16bits)
			{
				c=str.c_str()[0];
				if (c==10)// j'insere a la barbare des \n dans l'analyse sans tenir compte de l'encodage, donc cas particulier pour ces retours
				{
					ret+="\n\0";
					str=str.substr(1);
				}
				else
				{
					ret+=unicode_2_utf8(str.substr(0,2));
					str=str.substr(2);
				}
			}
			else
			{
				c=str.c_str()[0];
				if ((c<32)&&(c!=10)&&(c!=13))
				{
					ret+=" \0";
				}
				else
					ret+=ansi_2_utf8(str.substr(0,1));
				str=str.substr(1);
			}
		}
	}
	return ret;
}

/************************/
TBMP *TPDFReader::cmyk_to_rgb(unsigned char *imgbuf,objet *descriptor)
/************************/
{
	int a,b,c,d,x,y,width,height,bpc; // bpc = bits par composant
	png_img *png;
	objet *subobj;
	TBMP *bmp;
	unsigned char *pngbuf;
	if (!cmyktorgb)//chargement de la map de traduction
	{
		cmyktorgb=new TBMP;
		if (png=png_extract_bloc((char *)pngfilecmyktorgb.c_str()))
		{
			png_inflate(png); //decompression
			png_unfiltr(png);//defiltrage
			cmyktorgb->setres(png->ihdr.x,png->ihdr.y);
			pngbuf=png_palettise(png);// desentrelacage, et passage en 24 bits, + 8 bits alpha si il y a
			memcpy(cmyktorgb->getptr(),pngbuf,3*png->ihdr.x*png->ihdr.y);
			delete [] (png->idat);
			delete [] (png->bufout);
			delete [] pngbuf;
			delete png;
		}
	}
	subobj=searchdico(descriptor,"Width\0",false);
	width=subobj->entier;
	subobj=searchdico(descriptor,"Height\0",false);
	height=subobj->entier;
	subobj=searchdico(descriptor,"BitsPerComponent\0",false);
	bpc=subobj->entier;
	bmp=new TBMP;
	bmp->setres(width,height);
	switch(bpc)
	{
		case 8:
			for(b=0;b<height;b++)
			{
				c=(b*width)<<2;
				for(a=0;a<width;a++)
				{
					d=(a<<2)+c;
					x=imgbuf[d]/5;
					d++;
					x+=(imgbuf[d]/5)*52;
					d++;
					y=imgbuf[d]/5;
					d++;
					y+=(imgbuf[d]/5)*52;
					bmp->setpixel(a,b,cmyktorgb->getpixel(x,y));
				}
			}
		break;
		case 1:
			d=0;
			for(b=0;b<height;b++)
			{
				for(a=0;a<width;a+=2)
				{
					x=0;
					if (imgbuf[d]&0x80) x+=51;
					if (imgbuf[d]&0x40) x+=51*52;
					y=0;
					if (imgbuf[d]&0x20) y+=51;
					if (imgbuf[d]&0x10) y+=51*52;
					bmp->setpixel(a,b,cmyktorgb->getpixel(x,y));
					d++;
					x=0;
					if (imgbuf[d]&0x08) x+=51;
					if (imgbuf[d]&0x04) x+=51*52;
					y=0;
					if (imgbuf[d]&0x02) y+=51;
					if (imgbuf[d]&0x01) y+=51*52;
					bmp->setpixel(a+1,b,cmyktorgb->getpixel(x,y));
					d++;
				}
			}
		break;
		default:
		break;
	}
	return bmp;
}

/************************/
TBMP *TPDFReader::gray_to_rgb(unsigned char *imgbuf,objet *descriptor)
/************************/
{
	int a,b,c,width,height,bpc; // bpc = bits par composant
	TBMP *bmp;
	objet *subobj;
	subobj=searchdico(descriptor,"Width\0",false);
	width=subobj->entier;
	subobj=searchdico(descriptor,"Height\0",false);
	height=subobj->entier;
	subobj=searchdico(descriptor,"BitsPerComponent\0",false);
	bpc=subobj->entier;
	bmp=new TBMP;
	bmp->setres(width,height);
	switch(bpc)
	{
		case 8:
			for(b=0;b<height;b++)
			{
				c=(b*width);
				for(a=0;a<width;a++)
				{
					bmp->setpixel(a,b,imgbuf[c+a]*0x010101);
				}
			}
		break;
		default:
		break;
	}
	return bmp;
}

/************************/
pdf_page *TPDFReader::getpage(int numero,bool withxobjects,bool *encodage,bool strictunicode,string encodingfileerror)//encodage va tres vite disparaitre, il signale que l'unicode n'est pas present (et que donc le resultat est potentiellement incorrect)
/************************/
{
/*
encore une connerie de ces cretins d'ingenieurs de chez adobe (faudrai leur expliquer qu'il faut recruter a bac+5, pas a -5, mais vu qu'ils font tout a l'envers...)
il ont pondu l'arborescence des pages, chose totalement inutile dans le pdf, juste pour "optimisation", ils optimisent surtout le temps passé a coder le lecteur de pdf ...

337 0 obj << /Type /Pages /Kids [335 0 R 336 0 R                                 ] /Count 62 >> endobj

l'objet 337, racine des pages, a 2 branches et nous indique qu'il y a un total de 62 pages dans le document (ca les auraient tué de limiter le kids aux 62 elements direct...) :
335 0 obj << /Type /Pages /Kids [  4 0 R  43 0 R  77 0 R 108 0 R 139 0 R 170 0 R ] /Count 36 >> endobj
336 0 obj << /Type /Pages /Kids [201 0 R 232 0 R 263 0 R 294 0 R 325 0 R         ] /Count 26 >> endobj

ces branches ont elles meme d'autres branches, je ne montre que pour la 1ere branche :
  4 0 obj << /Type /Pages /Kids [  3 0 R  16 0 R  21 0 R  26 0 R  31 0 R  37 0 R ] /Count 6  >> endobj
 43 0 obj << /Type /Pages /Kids [ 42 0 R  48 0 R  53 0 R  58 0 R  63 0 R  70 0 R ] /Count 6  >> endobj
 77 0 obj << /Type /Pages /Kids [ 76 0 R  82 0 R  87 0 R  92 0 R  97 0 R 102 0 R ] /Count 6  >> endobj
108 0 obj << /Type /Pages /Kids [107 0 R 113 0 R 118 0 R 123 0 R 128 0 R 133 0 R ] /Count 6  >> endobj
etc... (morceaux d'exemple (meme pas mixé dans le yahourt juste pour bien les sentir passer) pris du PDF reference)
*/
	int a;
FILE *fencode;
time_t rawtime;
struct tm * timeinfo;
	pdf_page *pdfpage;
	pdf_content *pdfcontent;
	objet *obj,*subobj,*subobj2,*subobj3,*subobj4,*pageobj=0,*kids=0,*entry,*strmcontent;
	pdf_content *strmobj;
	string str;
	TList<charmaping> fonts;// liste de charmaping
	charmaping *cmap;
	TList<imagemaping> ID_imgs;// liste de imagemaping
	imagemaping *ID_img;
	pdf_font *font;
	char buf[BUFSIZE];
	TBMP *bmp;
	pdfpage=new (pdf_page);
	pdfpage->canvasx1=0;
	pdfpage->canvasx2=0;
	pdfpage->canvasy1=0;
	pdfpage->canvasy2=0;
	pdfpage->cropx1=0;
	pdfpage->cropy1=0;
	pdfpage->cropx2=0;
	pdfpage->cropy2=0;
	pdfpage->trimx1=0;
	pdfpage->trimx2=0;
	pdfpage->trimy1=0;
	pdfpage->trimy2=0;
	obj=searchdico(&trailer,"Root\0",false);
	obj=searchdico(obj,"Pages\0",false);
	a=0;
	do
	{
		subobj=searchdico(obj,"Type\0",false);
		if (subobj->chaine=="Pages\0")// on a un noeud, on va explorer les branches qui en decoule
		{
			subobj=searchdico(obj,"Count\0",false);
			if ((subobj->entier+a)>numero)//la page qui nous interesse est dans cette branche
			{
				subobj=searchdico(obj,"MediaBox\0",false);// MediaBox[0 0 450 450] taille de la page
				if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
				{
					subobj->entries.gotobegin();
					pdfpage->trimx1=pdfpage->canvasx1=pdfpage->cropx1=getfloat(subobj->entries.getnext());
					pdfpage->trimy1=pdfpage->canvasy1=pdfpage->cropy1=getfloat(subobj->entries.getnext());
					pdfpage->trimx2=pdfpage->canvasx2=pdfpage->cropx2=getfloat(subobj->entries.getnext());
					pdfpage->trimy2=pdfpage->canvasy2=pdfpage->cropy2=getfloat(subobj->entries.getnext());
				}
				subobj=searchdico(obj,"CropBox\0",false);// CropBox[0 0 531 666] marges de rendu de la page (entree optionnelle)
				if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
				{
					subobj->entries.gotobegin();
					pdfpage->trimx1=pdfpage->cropx1=getfloat(subobj->entries.getnext());
					pdfpage->trimy1=pdfpage->cropy1=getfloat(subobj->entries.getnext());
					pdfpage->trimx2=pdfpage->cropx2=getfloat(subobj->entries.getnext());
					pdfpage->trimy2=pdfpage->cropy2=getfloat(subobj->entries.getnext());
				}
				subobj=searchdico(obj,"TrimBox\0",false);// TrimBox[0 0 531 666] marges de decoupe de la page (taille finale, entree optionnelle)
				if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
				{
					subobj->entries.gotobegin();
					pdfpage->trimx1=getfloat(subobj->entries.getnext());
					pdfpage->trimy1=getfloat(subobj->entries.getnext());
					pdfpage->trimx2=getfloat(subobj->entries.getnext());
					pdfpage->trimy2=getfloat(subobj->entries.getnext());
				}
				kids=searchdico(obj,"Kids\0",true);
				switch(kids->type)
				{
				case OBJREF:
					kids->entries.insert(kids,-1,false);
				case OBJTAB:
					kids->entries.gotobegin();
					subobj=kids->entries.getnext();// un OBJREF devrait ressortir, l'un des elements de Kids
					obj=searchxref(subobj->entier);//on lance une iteration
				}
			}
			else
			{
				if (kids)
				{
					a+=subobj->entier;
					subobj=kids->entries.getnext();
					if (subobj->type==OBJREF)
						obj=searchxref(subobj->entier);
					else
						pageobj=newobjet();// plus de pages dispos, ou probleme dans le pdf (pas un objref)
				}
				else
					pageobj=newobjet();//l'utilisateur demande une page qui n'existe pas
			}
		}
		else//un objet page est present
		{
			if (a==numero)
			{
				pageobj=obj;
			}
			else
			{
				subobj=kids->entries.getnext();
				obj=searchxref(subobj->entier);
				a++;
			}
		}
	}while(!pageobj);
	if (pageobj->type!=OBJNULL)// la page a ete trouvé on peut l'analyser
	{
		subobj=searchdico(pageobj,"MediaBox\0",false);// MediaBox[0 0 450 450] taille de la page
		if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
		{
			subobj->entries.gotobegin();
			pdfpage->trimx1=pdfpage->canvasx1=pdfpage->cropx1=getfloat(subobj->entries.getnext());
			pdfpage->trimy1=pdfpage->canvasy1=pdfpage->cropy1=getfloat(subobj->entries.getnext());
			pdfpage->trimx2=pdfpage->canvasx2=pdfpage->cropx2=getfloat(subobj->entries.getnext());
			pdfpage->trimy2=pdfpage->canvasy2=pdfpage->cropy2=getfloat(subobj->entries.getnext());
		}
		subobj=searchdico(obj,"CropBox\0",false);// CropBox[0 0 531 666] marges de rendu de la page (entree optionnelle)
		if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
		{
			subobj->entries.gotobegin();
			pdfpage->trimx1=pdfpage->cropx1=getfloat(subobj->entries.getnext());
			pdfpage->trimy1=pdfpage->cropy1=getfloat(subobj->entries.getnext());
			pdfpage->trimx2=pdfpage->cropx2=getfloat(subobj->entries.getnext());
			pdfpage->trimy2=pdfpage->cropy2=getfloat(subobj->entries.getnext());
		}
		subobj=searchdico(obj,"TrimBox\0",false);// TrimBox[0 0 531 666] marges de decoupe de la page (taille finale, entree optionnelle)
		if ((subobj->type==OBJTAB)&&(subobj->entries.size()==4))
		{
			subobj->entries.gotobegin();
			pdfpage->trimx1=getfloat(subobj->entries.getnext());
			pdfpage->trimy1=getfloat(subobj->entries.getnext());
			pdfpage->trimx2=getfloat(subobj->entries.getnext());
			pdfpage->trimy2=getfloat(subobj->entries.getnext());
		}
		if (withxobjects)
		{
			subobj=searchdico(pageobj,"Resources\0",false);// Resources<</XObject<</Im0 213 0 R/Im1 964 0 R extraction des images
			if (subobj->type==OBJDICO)
			{
				subobj=searchdico(subobj,"XObject\0",false);
				if (subobj->type==OBJDICO)
				{
					str=workingdir;
#ifdef WIN32
					sprintf(buf,"%d\\\0",numero+1);
					str+=buf;
					mkdir(str.c_str());
#else
					sprintf(buf,"%d/\0",numero+1);
					str+=buf;
					mkdir(str.c_str(),S_IRWXU | S_IRWXG | S_IROTH | S_IXOTH);
#endif
					subobj->entries.gotobegin();
					while(entry=subobj->entries.getnext())
					{
						subobj2=searchxref(entry->entier);
						subobj3=searchdico(subobj2,"Subtype\0",false);
						if ((subobj3->chaine=="Image\0")&&(subobj2->stream.size()>0))
						{
							str=workingdir;
#ifdef WIN32
							sprintf(buf,"%d\\\0",numero+1);
#else
							sprintf(buf,"%d/\0",numero+1);
#endif
							str+=buf;
							str+=entry->key;
							subobj3=searchdico(subobj2,"Filter\0",false);
							if (subobj3->chaine=="DCTDecode\0")//DCT = discrete cosine transform, donc image jpeg (je pense que la relation est fiable)
							{
								str+=".jpg\0";
								ID_img= new imagemaping;
								ID_img->ID=entry->key;
								ID_img->url=str;
								ID_img->colorspace="RGB\0";
								subobj3=searchdico(subobj2,"ColorSpace\0",false);
								if (subobj3->chaine=="DeviceCMYK\0")//detection quadrichromie, pour le moment on renvoi CMYK, on fera le traitement + tard
									ID_img->colorspace="CMYK\0";
								ID_imgs.insert(ID_img,-1,true);
								subobj2->stream.savetofile((char *)str.c_str());//pour le moment le jpeg est sauvé tel quel, y compris en format CMYK, on verra + tard pour la conversion
							}
							else //non compressé (?) l'image sera sous forme BMP
							{
								str+=".bmp\0";
								ID_img= new imagemaping;
								ID_img->ID=entry->key;
								ID_img->url=str;
								ID_img->colorspace="RGB\0";
								ID_imgs.insert(ID_img,-1,true);
								subobj3=searchdico(subobj2,"ColorSpace\0",false);
								a=0;
								if (subobj3->chaine=="DeviceCMYK\0")// on va convertir de CMYK en RGB
								{
									bmp=cmyk_to_rgb(subobj2->stream.getptr(),subobj2);
									a=1;
								}
								if (subobj3->chaine=="DeviceGray\0")// niveaux de gris
								{
									bmp=gray_to_rgb(subobj2->stream.getptr(),subobj2);
									a=1;
								}
								if (!a)// RGB par defaut
								{
									bmp=new TBMP;
									subobj3=searchdico(subobj2,"Width\0",false);
									a=subobj3->entier;
									subobj3=searchdico(subobj2,"Height\0",false);
									bmp->setres(a,subobj3->entier);
									a=bmp->getheight()*bmp->getwidth()*3;
									if (a>subobj2->stream.size())//on depasse pas la taille du buffer
										a=subobj2->stream.size();
									memcpy(bmp->getptr(),subobj2->stream.getptr(),a);
								}
								bmp->savetofile((char *)str.c_str());
								delete bmp;
							}
						}
					}
				}
			}
		}
		subobj=searchdico(pageobj,"Resources\0",false);// Resources<</Font<</T1_0 162 0 R /T1_1 163 0 R /T1_2 164 0 R>>
		if (subobj->type==OBJDICO)
		{
			subobj=searchdico(subobj,"Font\0",false);
			if (subobj->type==OBJDICO)
			{
				subobj->entries.gotobegin();
				while(entry=subobj->entries.getnext())
				{
					font=new (pdf_font);
					pdfpage->fonts.insert(font,-1,true);
					cmap=new (charmaping);
					fonts.insert(cmap,-1,true);
					cmap->ID=entry->key;
					font->ID=entry->key;
					subobj2=searchxref(entry->entier);
					subobj3=searchdico(subobj2,"BaseFont\0",true);
					if (subobj3->type==OBJNAME) font->nom=subobj3->chaine;
					subobj3=searchdico(subobj2,"Encoding\0",false);
					switch(subobj3->type)
					{
						case OBJDICO:
							subobj4=searchdico(subobj3,"BaseEncoding\0",false);
							switch(subobj4->type)
							{
								case OBJNAME:
									buildcmap(subobj4->chaine,cmap);
								break;
								case OBJNULL:
									buildcmap("Standart\0",cmap);
								break;
							}
							subobj4=searchdico(subobj3,"Differences\0",false);
							builddifferencecmap(subobj4,cmap);
						break;
						case OBJNAME:
							buildcmap(subobj3->chaine,cmap);
						break;
						case OBJNULL:
							buildcmap("Standart\0",cmap);
						break;
					}
					if (cmap->chartranslate.size()==0)//pas d'encodage trouvé (hormis le Identity-H), on tente l'unicode
					{
							subobj3=searchdico(subobj2,"ToUnicode\0",false);
							extractcmap(subobj3,cmap);//si "ToUnicode" est present, et qu'il y a une cmap de presente, alors la fonction va replir le cmap->chartranslate
					}
					*encodage=true;
					if (strictunicode&&(cmap->chartranslate.size()==0)&&(!cmap->is16bits))//si tjs pas d'encodage, on declenche la sortie de fichier
					{
						*encodage=false;
						time ( &rawtime );
						timeinfo = localtime ( &rawtime );
						str=asctime (timeinfo) ;
						while(str.c_str()[str.length()-1]<32) str=str.substr(0,str.length()-1);//le asctime donne un retour chariot genant a la fin
						str+="|\0";
						str+=pdffilename;
						str+="|\0";
						str+=font->nom;
						str+="|\0";
						subobj3=searchdico(subobj2,"Encoding\0",false);
						switch(subobj3->type)
						{
							case OBJDICO:
								subobj3=searchdico(subobj3,"BaseEncoding\0",false);
								str+=subobj3->chaine;
							break;
							case OBJNAME:
								str+=subobj3->chaine;
							break;
							default:
							case OBJNULL:
								str+="inconnu\0";
							break;
						}
						str+="\n\0";
						fencode=fopen(encodingfileerror.c_str(),"ab");
						fwrite(str.c_str(),1,str.length(),fencode);
						fclose(fencode);
					}
				}
			}
		}
		strmcontent=newobjet();// la super mega idee d'Adobe : decouper le flux de donnees ! ce qui donne une compression de moins bonne qualité, un fichier pdf plus gros et du pre/post traitement supplementaire ! y a pas a dire, ils sont vraiment doué pour perdre leur temps (et faire perdre ceux des autres)
		subobj=searchdico(pageobj,"Contents\0",false);// Contents[3 0 R ] contenu de la page
		switch(subobj->type)
		{
		case OBJDICO:
		case OBJREF:
			subobj->entries.insert(subobj,-1,false);
		case OBJTAB:
			subobj->entries.gotobegin();
			while(subobj2=subobj->entries.getnext())
			{
				switch(subobj2->type)
				{
				case OBJREF:
					subobj2=searchxref(subobj2->entier);
					subobj->entries.insert(subobj2,-1,false);
				break;
				case OBJTAB:
					subobj2->entries.gotobegin();
					while(subobj3=subobj2->entries.getnext())
						subobj->entries.insert(subobj3,-1,false);
				break;
				case OBJDICO:
					strmcontent->stream.write(subobj2->stream.getptr(),strmcontent->stream.size(),subobj2->stream.size());// donc on recolle les morceaux dans l'objet factice "strmcontent"
				break;
				default:
				break;
				}
			}
		}
		if (strmcontent->stream.size()>0)
		{
			build_strmobjs(strmcontent);
			strmcontent->contents.gotobegin();
			while(strmobj=strmcontent->contents.getnext())
			{
				pdfcontent=new(pdf_content);
				pdfcontent->type=strmobj->type;
				pdfpage->contents.insert(pdfcontent,-1,true);
				switch(strmobj->type)
				{
				case PDF_CONTENTTEXT:
					pdfcontent->datatxt=strmobj->datatxt;
					fonts.gotobegin();
					while(cmap=fonts.getnext())
					{
						if (cmap->ID==pdfcontent->datatxt.fonte) pdfcontent->datatxt.texte=cmaptranslate(pdfcontent->datatxt.texte,cmap);
					}
				break;
				case PDF_CONTENTIMG:
					pdfcontent->dataimg=strmobj->dataimg;
					ID_imgs.gotobegin();
					while(ID_img=ID_imgs.getnext())
						if (ID_img->ID==pdfcontent->dataimg.url)
						{
							pdfcontent->dataimg.url=ID_img->url;
							pdfcontent->dataimg.colorspace=ID_img->colorspace;
						}
				break;
				}
			}
		}
		delete strmcontent;
	}
	clear_xref();//purge les objets (mais pas la liste) contenu dans le xref, pour economiser la ram
	return pdfpage;
}

/************************/
void TPDFReader::filespaces(int nbre,FILE *f)
/************************/
{
	int a;
	for(a=0;a<nbre;a++) fprintf(f,"  \0");
}

/************************/
void TPDFReader::fileobj(objet *obj,int decalage,string dir,FILE *f,TList<int> *objs)
/************************/
{
	objet *subobj,*entry;
	string str;
	char buf[50];
	int a;
	if (fileptr)//verif si le pdf chargé est valide (avec donc le trailer et xref chargé)
	{
		filespaces(decalage,f);
		switch(obj->type)
		{
		case OBJNULL:
			fprintf(f,"objet null !\n\0");
		break;
		case  OBJBOOL:
			if (obj->entier)
				fprintf(f,"bool : true\n\0");
			else
				fprintf(f,"bool : false\n\0");
		break;
		case  OBJINT:
			fprintf(f,"entier : %d\n\0",obj->entier);
		break;
		case  OBJFLOAT:
			fprintf(f,"float : %f\n\0",getfloat(obj));
		break;
		case  OBJSTR:
			fprintf(f,"chaine : %s\n\0",obj->chaine.c_str());
		break;
		case  OBJNAME:
			fprintf(f,"name : /%s\n\0",obj->chaine.c_str());
		break;
		case  OBJTOKEN:
			fprintf(f,"token : %s\n\0",obj->chaine.c_str());
		break;
		case  OBJREF:
			fprintf(f,"indirection : %d %d R\n\0",obj->entier,obj->decimal);
			buildtree(obj->entier,dir,objs);
		break;
		case  OBJTAB:
			fprintf(f,"[\n\0");
			obj->entries.gotobegin();
			a=0;
			while(subobj=obj->entries.getnext())
			{
				str=dir;
#ifdef WIN32
				sprintf(buf,"%d\\",a);
				str+=buf;
				mkdir(str.c_str());
#else
				sprintf(buf,"%d/",a);
				str+=buf;
				mkdir(str.c_str(),S_IRWXU | S_IRWXG | S_IROTH | S_IXOTH);
#endif
				fileobj(subobj,decalage+1,str,f,objs);
				a++;
			}
			filespaces(decalage,f);
			fprintf(f,"]\n\0");
		break;
		case  OBJDICO:
			fprintf(f,"<<\n\0");
			obj->entries.gotobegin();
			while(entry=obj->entries.getnext())
			{
				filespaces(decalage,f);
				fprintf(f,"/%s\n\0",entry->key.c_str());
				str=dir;
				str+=entry->key;
				str+="\\";
#ifdef WIN32
				str+="\\";
				mkdir(str.c_str());
#else
				str+="/";
				mkdir(str.c_str(),S_IRWXU | S_IRWXG | S_IROTH | S_IXOTH);
#endif
				fileobj(entry,decalage+1,str,f,objs);
			}
			filespaces(decalage,f);
			fprintf(f,">>\n\0");
		break;
		}
	}
}

/************************/
void TPDFReader::buildtree(int numero,string dir,TList<int> *objs)
/************************/
{
	FILE *f;
	objet *obj;
	string str;
	int *a,b;
	char buf[50];
	if (fileptr)//verif si le pdf chargé est valide (avec donc le trailer et xref chargé)
	{
		if (numero==-1)
		{
			dir=workingdir;
			str=dir;
			str+="trailer.txt";
			obj=&trailer;
			objs=new(TList<int>);
			b=1;
		}
		else
		{
			b=1;
			objs->gotobegin();
			while(a=(int *)objs->getnext())
				if (*a==numero) b=0;
			if (b)
			{
				str=dir;
				sprintf(buf,"%d.txt",numero);
				str+=buf;
				obj=searchxref(numero);
				a=new (int);
				*a=numero;
				objs->insert(a,-1,true);
			}
		}
		if (b)
		{
			f=fopen(str.c_str(),"wb");
			fileobj(obj,0,dir,f,objs);
			fclose(f);
			if(obj->stream.size())
			{
				str=dir;
				str+="stream.bin\0";
				f=fopen(str.c_str(),"wb");
				fwrite(obj->stream.getptr(),1,obj->stream.size(),f);
				fclose(f);
			}
		}
	}
}

/************************/
void TPDFReader::closefile()
/************************/
{
	trailer.entries.clear();
	trailer.type=OBJNULL;
	clear_xref();
	xreftree.clear();
	if (fileptr) fclose(fileptr);
	fileptr=0;
}

/************************/
TPDFReader::TPDFReader()
/************************/
{
	fileptr=0;
	cmyktorgb=0;
	objnull=newobjet();
#ifdef WIN32
	workingdir=".\\\0";
#else
	workingdir="./\0";
#endif
}

/************************/
TPDFReader::~TPDFReader()
/************************/
{
	clear_xref();
	if (cmyktorgb) delete cmyktorgb;
	if (fileptr) fclose(fileptr);
	delete objnull;
}
