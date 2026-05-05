/***************************************
* classe du calcul matriciel           *
* (a completer selon les besoins...)   *
*                                      *
* ecrit par Jack3D 23 avril 2007       *
****************************************/

#include "matrice.h"

/************************/
TMatrice::TMatrice(int l,int c)
/************************/
{
	int a;
	nbreligne=0;
	nbrecolone=0;
	buf=0;
	if ((l>0)&&(c>0))
	{
		nbreligne=l;
		nbrecolone=c;
		buf=new double[l*c];
		for(a=0;a<(l*c);a++) buf[a]=0;
	}
}

/************************/
TMatrice::TMatrice()
/************************/
{
	nbreligne=0;
	nbrecolone=0;
	buf=0;
}

/************************/
TMatrice::TMatrice(const TMatrice &other)
/************************/
{
	nbrecolone=other.nbrecolone;
	nbreligne=other.nbreligne;
	buf=new double[nbrecolone*nbreligne];
	memcpy(buf,other.buf,sizeof(double)*nbrecolone*nbreligne);
}

/************************/
TMatrice::~TMatrice()
/************************/
{
	if (buf) delete [] buf;
}

/************************/
void TMatrice::newdim(int l,int c)
/************************/
{
	int a;
	if ((l>0)&&(c>0))
	{
		nbreligne=l;
		nbrecolone=c;
		if (buf) delete [] buf;
		buf=new double[l*c];
		for(a=0;a<(l*c);a++) buf[a]=0;
	}
}

/************************/
void TMatrice::setidentity()
/************************/
{
	int a;
	if (nbreligne==nbrecolone)
	{
		for(a=0;a<(nbreligne*nbrecolone);a++) buf[a]=0;
		for(a=0;a<nbreligne;a++) buf[a*(nbreligne+1)]=1;
	}
}

/************************/
void TMatrice::setval(int x, int y,double val)
/************************/
{
	if((x<nbrecolone)&&(y<nbreligne))
		buf[x+y*nbrecolone]=val;
}

/************************/
double TMatrice::getval(int x, int y)
/************************/
{
	if((x<nbrecolone)&&(y<nbreligne))
		return buf[x+y*nbrecolone];
	else
		return 0;
}

/************************/
void TMatrice::fill(double val)
/************************/
{
	int a;
	for(a=0;a<(nbreligne*nbrecolone);a++) buf[a]=val;
}

/************************/
TMatrice & TMatrice::operator *(const TMatrice &m)
/************************/
{
	int a,b,c;
	TMatrice *tmp=0;
	if(nbrecolone == m.nbreligne)
	{
		tmp=new TMatrice(nbreligne,m.nbrecolone);
		for(a=0;a<m.nbrecolone;a++)
			for(b=0;b<nbreligne;b++)
				for(c=0;c<nbrecolone;c++)
					tmp->buf[a+b*m.nbrecolone]+=buf[c+b*nbrecolone]*m.buf[a+c*m.nbrecolone];
	}
	return *tmp;
}

/************************/
TMatrice & TMatrice::operator *(const double val)
/************************/
{
	int a;
	for(a=0;a<(nbreligne*nbrecolone);a++) buf[a]*=val;
	return *this;
}

/************************/
TMatrice & TMatrice::operator =(const TMatrice &m)
/************************/
{
	if(this != &m) //assignation M = M impossible
	{
		nbrecolone=m.nbrecolone;
		nbreligne=m.nbreligne;
		if (buf) delete [] buf;
		buf=new double[nbrecolone*nbreligne];
		memcpy(buf,m.buf,sizeof(double)*nbrecolone*nbreligne);
	}
	return *this;
}

/************************/
void TMatrice::printmatrice()
/************************/
{
	int a,b;
	for(a=0;a<nbreligne;a++)
	{
		for(b=0;b<nbrecolone;b++)
			printf(" %5.2f",buf[b+a*nbrecolone]);
		printf("\n");
	}
}
