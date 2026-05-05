/***************************************
* classe du calcul matriciel           *
* (a completer selon les besoins...)   *
*                                      *
* ecrit par Jack3D 23 avril 2007       *
****************************************/

#ifndef MATRICE_H
#define MATRICE_H

#include <string>//pour le memcpy

/************************/
class TMatrice
/************************/
{
	int nbreligne;
	int nbrecolone;
	double *buf;
public:
	TMatrice();
	TMatrice(int l,int c);
	TMatrice(const TMatrice &other);
	~TMatrice();
	void newdim(int l,int c);// ceci ecrase toutes les valeurs presentes dans la marice actuelle
	void fill(double val);
	void setidentity();
	void setval(int x, int y,double val);
	double getval(int x, int y);
	TMatrice & operator *(const double val);
	TMatrice & operator *(const TMatrice &m);
  TMatrice & operator =(const TMatrice &m);
	void printmatrice();
};
#endif //MATRICE_H
