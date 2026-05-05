/***************************************
* routines de gestion de templates     *
*                                      *
* ecrit par Jack3D 1 avril 2007        *
****************************************/

#include "template.h"

/************************/
int TTemplate::loadfromfile(char *filename)
/************************/
{
  int length,res=0;
  char *buf;
	FILE *f;
	f=fopen(filename,"rb");
	if (f)
	{
		res=1;
		fseek(f,0,SEEK_END);
		length = ftell(f);
		buf = new char [length+1];
		fseek(f,0,SEEK_SET);
		fread(buf,length,1,f);
		buf[length]=0;
		fclose(f);
		buffer=buf;
	}
	return res;
}

/************************/
string TTemplate::replacetokens(TList<token> *toks,string schema)
/************************/
{
	string strtoken,header,footer;
	string::size_type a;
	token *t;
	toks->gotobegin();
	while(t=toks->getnext())
	{
		strtoken=key_token+t->k;
		a=schema.find(strtoken);
		while (a!=string::npos)//chaine trouvé
		{
			header=schema.substr(0,a);
			footer=schema.substr(a+strtoken.length());
			schema=header+t->v+footer;
			a=schema.find(strtoken);
		}
	}
	return schema;
}

/************************/
string TTemplate::buildloop(descloop *l,string schema)
/************************/
{
	string ret,subschema,partialschema,header,footer;
	string::size_type a,b;
	int c,d;
	descgroup *p;
	descloop *l2;
	a=schema.find(key_bloop+l->nom,0);
	b=schema.find(key_eloop+l->nom,0);
	if ((a!=string::npos)&&(b!=string::npos)&&(b>a))//chaine trouvé, le end APRES le begin
	{
		header=schema.substr(0,a);
		subschema=key_eloop+l->nom;
		footer=schema.substr(b+subschema.length());
		subschema=key_bloop+l->nom;
		subschema=schema.substr(0,b).substr(a+subschema.length());
		l->groups.gotobegin();
		c=0;
		while (p=l->groups.getnext())
		{
			partialschema=subschema;
			c++;
			p->loops.gotobegin();
			d=0;
			while (l2=p->loops.getnext())
			{
				d++;
				partialschema=buildloop(l2,partialschema);
			}
			ret+=replacetokens(&(p->tokens),partialschema);
		}
		ret=header+ret+footer;
	}
	else
		ret=schema;
	return ret;
}

/************************/
int TTemplate::buildout(string filename)
/************************/
{
	int ret=0;
	FILE *f;
	string out;
	f=fopen(filename.c_str(),"wb");
	if (f)
	{
		ret=1;
		out=buildloop(&root,key_bloop+root.nom+buffer+key_eloop+root.nom);//encadrage de !beginlooproot et !endlooproot
		fwrite(out.c_str(),1,out.length(),f);
		fclose(f);
	}
	return ret;
}

/************************/
void TTemplate::addloop(string n)
/************************/
{
	descloop *l;
	l=new(descloop);
	l->nom=n;
	currentgroup->loops.insert(l,-1,true);
	currentgroup->loops.gotoend();
}

/************************/
int TTemplate::selectloop(string n)
/************************/
{
	string str;
	string::size_type a;
	descloop *l;
	int ret=0;
	if (currentgroup)
	{
		currentgroup->loops.gotobegin();
		while((l=currentgroup->loops.getnext())&&!ret)
		{
			a=l->nom.find(n);
			if (a!=string::npos)//chaine trouvé
			{
				currentloop=l;
				ret=1;
			}
		}
		currentgroup=currentloop->groups.getcurrent();
	}
	return ret;
}

/************************/
void TTemplate::addgroup()
/************************/
{
	descgroup *g;
	g=new(descgroup);
	currentloop->groups.insert(g,-1,true);
	currentloop->groups.gotoend();
	currentgroup=g;
}

/************************/
void TTemplate::selectgroup(int idx)
/************************/
{
	currentgroup=currentloop->groups.get(idx);//le pointeur interne de la TList est positioné
}

/************************/
void TTemplate::addtoken(string k,string v)
/************************/
{
	token *t;
	t=new(token);
	t->k=k;
	t->v=v;
	currentgroup->tokens.insert(t,-1,true);
}

/************************/
void TTemplate::selectroot()
/************************/
{
	currentloop=&root;
	currentgroup=root.groups.getcurrent();
}

/************************/
void TTemplate::setkeys(string keytoken,string beginloop,string endloop)
/************************/
{
	key_token=keytoken;
	key_bloop=beginloop;
	key_eloop=endloop;
}

/************************/
TTemplate::TTemplate()
/************************/
{
	root.nom="root\0";
	currentloop=&root;
	currentgroup=0;
	key_token="!\0";
	key_bloop="!beginloop\0";
	key_eloop="!endloop\0";
}

/************************/
TTemplate::~TTemplate()
/************************/
{
}
