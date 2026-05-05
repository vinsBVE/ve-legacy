/*********************************************************************
* simple gestion de liste chaine                                    *
*                                                                    *
* ecrit par Jack3D 27 mars 2007                                      *
*                                                                    *
* revision 28 juin 07 :                                              *
* modification par les templates pour une gestion + propre de la ram *
* cas exeptionnel : pas de .cpp a cause du template                  *
*                                                                    *
**********************************************************************/

#ifndef LINKEDLIST_H
#define LINKEDLIST_H

/************************/
template <typename T> class TList
/************************/
{

	/************************/
	struct maillon
	/************************/
	{
		T *ptr;
		bool master;//indiquera si la liste est autoris a detruire cet objet (la liste est maitre de l'objet)
		maillon *prev;
		maillon *next;
	};

	int nombre;
	maillon *first;
	maillon *last;
	maillon *current;
	int (*sortfunction)(T *p1,T *p2);
public:
	
	/************************/
	TList()
	/************************/
	{
		nombre=0;
		first=0;
		last=0;
		current=0;
		sortfunction=0;
	}

	/************************/
	TList(TList<T> &other)
	/************************/
	{
		int a;
		maillon *m1,*m2,*m3;
		m1=other.first;
		m3=0;
		for(a=0;a<other.nombre;a++)
		{
			m2=new maillon;
			m2->ptr=new T;
			if (m1->ptr)
				*(m2->ptr)=*(m1->ptr);
			else
				m2->ptr=0;
			m2->master=true;
			m2->prev=m3;
			if (m3)
				m3->next=m2;
			else
				first=m2;
			m3=m2;
			m1=m1->next;
		}
		nombre=other.nombre;
		last=m2;
		current=first;
	}

	/************************/
	~TList()
	/************************/
	{
		clear();
	}

	/************************/
	T *get(int idx)
	/************************/
	{
		maillon *m;
		int a;
		m=first;
		if ((idx>=0)&&(idx<nombre))
		{
			for(a=0;a<idx;a++) m=m->next;
			current=m;
			return m->ptr;
		}
		else
			return 0;
	}

	/************************/
	void gotobegin()
	/************************/
	{
		current=first;
	}

	/************************/
	void gotoend()
	/************************/
	{
		current=last;
	}

	/************************/
	T *getcurrent()
	/************************/
	{
		maillon *m;
		if (current)
		{
			m=current;
			return m->ptr;
		}
		else
			return 0;
	}

	/************************/
	T *getprevious()
	/************************/
	{
		maillon *m;
		if (current)
		{
			m=current;
			current=m->prev;
			return m->ptr;
		}
		else
			return 0;
	}

	/************************/
	T *getnext()
	/************************/
	{
		maillon *m;
		if (current)
		{
			m=current;
			current=m->next;
			return m->ptr;
		}
		else
			return 0;
	}

	/************************/
	int size()
	/************************/
	{
		return nombre;
	}

	/************************/
	void insert(T *ptr,int idx,bool master)
	/************************/
	{
		maillon *m1,*m2;
		maillon *mnew;
		int a;
		mnew=new(maillon);
		mnew->ptr=ptr;
		mnew->master=master;
		if ((idx>=0)&&(idx<nombre))
		{
			m1=first;
			for(a=0;a<idx;a++) m1=m1->next;
			m2=m1->prev;
			if (m2)
			{
				mnew->prev=m2;
				mnew->next=m1;
				m2->next=mnew;
				m1->prev=mnew;
			}
			else //m2 vide => m1 est le 1er element de la liste, donc mnew devient le 1er, m1 passant second
			{
				mnew->prev=0;
				mnew->next=m1;
				m1->prev=mnew;
				first=mnew;
			}
		}
		else //ajout a la fin
		{
			if (nombre==0)
			{
				last=mnew;
				first=mnew;
				current=mnew;
				mnew->prev=0;
				mnew->next=0;
			}
			else
			{
				m1=last;
				mnew->prev=m1;
				mnew->next=0;
				m1->next=mnew;
				last=mnew;
			}
		}
		nombre++;
	}

	/************************/
	void remove(int idx)
	/************************/
	{
		maillon *m1,*m2,*m3;
		int a;
		if ((idx>=0)&&(idx<nombre))
		{
			m1=first;
			for(a=0;a<idx;a++) m1=m1->next;
			m2=m1->prev;
			m3=m1->next;
			if (m2)
				m2->next=m3;
			else
				first=m3;
			if (m3)
				m3->prev=m2;
			else
				last=m2;
			nombre--;
			if (m1->ptr&&m1->master) delete (m1->ptr);
			delete(m1);
		}
	}

	/************************/
	void clear()
	/************************/
	{
		int a;
		maillon *m1,*m2;
		m1=first;
		for(a=0;a<nombre;a++)
		{
			m2=m1->next;
			if (m1->ptr&&m1->master) delete(m1->ptr);
			delete(m1);
			m1=m2;
		}
		nombre=0;
		first=0;
		last=0;
		current=0;
	}

	/************************/
	void sort(bool down) // false = croissant (up), true = decroissant (down)
	/************************/
	{
		maillon *sortfirst=0;
		maillon *sortlast=0;
		maillon *sortprev=0;
		maillon *one=0;
		maillon *two=0;
		maillon *three=0;
		int a;
		if ((nombre>1)&&(sortfunction))
		{
			while(first)
			{
				one=first;
				two=one->next;
				while(two)
				{
					a=sortfunction(one->ptr,two->ptr);
					if (down) a*=-1;
					if (a==1) one=two;
					two=two->next;
				}// 'one' pointe sur l'element le + "petit" selon les fonctions fournies
				if (!sortfirst) sortfirst=one;
				sortlast=one;
				two=one->prev;
				three=one->next;
				if (three)
					three->prev=two;
				else
					last=two;
				if (two)
					two->next=three;
				else
					first=three;
				if (sortprev)
					sortprev->next=one;
				one->prev=sortprev;
				one->next=0;
				sortprev=one;
			}
			first=sortfirst;
			last=sortlast;
			current=first;
		}
	}

	/************************/
	void setsortfunction(int (*function)(T *valmin,T *valmax)) // la fonction de test doit accepter 2 "T *" pour comparer les 2 pointeur, et doit retourner -1 si valmin>valmax, 0 si valmin=valmax, 1 si valmin<valmax
	/************************/
	{
		sortfunction=function;
	}

	/************************/
	TList<T> & operator =(const TList<T> &other)
	/************************/
	{
		int a;
		clear();
		maillon *m1,*m2,*m3;
		m1=other.first;
		m3=0;
		for(a=0;a<other.nombre;a++)
		{
			m2=new maillon;
			m2->ptr=new T;
			if (m1->ptr)
				*(m2->ptr)=*(m1->ptr);
			else
				m2->ptr=0;
			m2->master=true;
			m2->prev=m3;
			if (m3)
				m3->next=m2;
			else
				first=m2;
			m3=m2;
			m1=m1->next;
		}
		nombre=other.nombre;
		last=m2;
		current=first;
		return *this;
	}

};

#endif //LINKEDLIST_H
