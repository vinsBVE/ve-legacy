/***************************************************************************
                                  phXPNG.cpp
                             -------------------
                 decompression format Portable Network Graphic

    Autor                : Jack3D
 ***************************************************************************/

/***************************************************************************
 *                                                                         	*
 *   This program is free software; you can redistribute it and/or modify  	*
 *   it under the terms of the GNU General Public License as published by  	*
 *   the Free Software Foundation; either version 2 of the License, or     	*
 *   (at your option) any later version.                                   	*
 *                                                                         	*
 ***************************************************************************/

#include "phXPNG.h"

/*int power(int a,int b)
{
  int c=1,d;
  for(d=0;d<b;d++)
    c=c*a;
  return c;
}*/

inline int min(int a,int b){ return (a<=b)?a:b; }
inline int max(int a,int b){ return (a>=b)?a:b; }
inline int abs(int a)      { return max(a,-a); }

void strwritetofile(FILE *f,char *str)
{
  int a;
  for(a=0;str[a];a++)
    fwrite(&(str[a]),1,1,f);
}

int strcomp(char *str1,char *str2)//inversé pour ressembler au strcmp standart
{
	int ret=0,a=-1;
	do
	{
		a++;
		if (str1[a]!=str2[a]) ret=1;
	}while(str1[a]&&(!ret));
	return ret;
}

bool png_sign(FILE *f) //signature des png
{
  bool ret=true;
  unsigned char test;
  int a;
  unsigned char s[]={137,80,78,71,13,10,26,10};
  if (f)
  {
    for(a=0;a<8;a++)
    {
      fread(&test,1,1,f);
      if (test!=s[a]) ret=false;
    }
  }
  else
    ret=false;
  return ret;
}

int png_extract_int(FILE *f)
{
  int a;
  unsigned char nb[4];
  if (fread(nb,4,1,f)>0)
  {
    a=nb[0];
    a=a*256+nb[1];
    a=a*256+nb[2];
    a=a*256+nb[3];
  }
  else
    a=-1;
  return a;
}

int png_extract_int(unsigned char *nb)
{
  int a;
  a=nb[0];
  a=a*256+nb[1];
  a=a*256+nb[2];
  a=a*256+nb[3];
  return a;
}

png_ihdr png_ihdr_interlace(png_ihdr hd,int passe) //calcule la taille x*y de l'image interlacé de la passe "passe"
{
  png_ihdr ret;
  ret=hd;
  int Starting_Row[]= { 0, 0, 0, 4, 0, 2, 0, 1 };
  int Starting_Col[]= { 0, 0, 4, 0, 2, 0, 1, 0 };
  int Row_Increment[]={ 1, 8, 8, 8, 4, 4, 2, 2 };
  int Col_Increment[]={ 1, 8, 8, 4, 4, 2, 2, 1 };
  ret.x=(hd.x-Starting_Col[passe])/Col_Increment[passe];
  if ((hd.x-Starting_Col[passe])%Col_Increment[passe]>0) ret.x++;
  ret.y=(hd.y-Starting_Row[passe])/Row_Increment[passe];
  if ((hd.y-Starting_Row[passe])%Row_Increment[passe]>0) ret.y++;
  return ret;
}

int png_calclenbufout(png_ihdr hd)
{
  int ret;
  if (hd.x>0)
  {
    ret=hd.x*hd.ech;
    if (hd.coul==2) ret*=3; //R G B
    if (hd.coul==4) ret*=2; //gris + alpha
    if (hd.coul==6) ret*=4; //R G B + alpha
    if (ret%8>0) ret+=8; // si octet incomplet, on ajoute 1 octet
    ret=hd.y*(1+ret/8);//y lignes composé d'octets (/8) + 1 pour le numero de filtre 0->4
  }
  else
    ret=0; //si pas de colonne, taille nulle, selon la RFC
  return ret;
}

int png_paeth(int a,int b,int c)
{
  int d,e,f,g;
  d=abs(b-c);
  e=abs(a-c);
  f=abs(a+b-2*c);
  ((d<=e)&&(d<=f))?g=a:(e<=f)?g=b:g=c;
  return g;
}

void png_unfiltr(png_img *data)
{
  int a,b,c,d,nb,opp,xsize,offbufin;
  png_ihdr hd2,hd3;
  offbufin=0;
  if (data->ihdr.entrel==1)
  {
    c=1;
    nb=8;
  }
  else
  {
    c=0;
    nb=1;
  }
  for(;c<nb;c++)
  {
    hd2=png_ihdr_interlace(data->ihdr,c);
    hd3=hd2;
    hd3.y=1;
    xsize=png_calclenbufout(hd3); //calcul de la taille d'1 ligne
    hd3.x=1;
    opp=png_calclenbufout(hd3)-1;// octets par pixels (et pas bits)
	//printf(">>%d\r\n",hd2.y);
    for(a=0;a<hd2.y;a++)
    {
      //printf("%d %d %d %d\n",(a*xsize)/256,((a*xsize)/16)%16,(a*xsize)%16,data->bufout[a*xsize+offbufin]);
      d=a*xsize+offbufin;
      switch(data->bufout[d])
      {
        case 1:for(b=1+opp+d;b<(xsize+d);b++)// filtre differentiel horizontal
                 data->bufout[b]=(data->bufout[b-opp]+data->bufout[b])%256;
          //printf("horiz ");
               break;
        case 2:if(a>0)// filtre differentiel vertical
                 for(b=1+d;b<(xsize+d);b++)
                   data->bufout[b]=(data->bufout[b-xsize]+data->bufout[b])%256;
          //printf("vert ");
               break;
        case 3:if(a==0)// filtre differentiel average, ligne 0
                 for(b=1+opp+d;b<(xsize+d);b++)
                   data->bufout[b]=(data->bufout[b-opp]/2+data->bufout[b])%256;
               else// filtre differentiel average, les autre lignes
               {
                 for(b=1+d;b<1+opp+d;b++)
                   data->bufout[b]=(data->bufout[b-xsize]/2+data->bufout[b])%256;
                 for(b=1+opp+d;b<xsize+d;b++)
                   data->bufout[b]=((data->bufout[b-xsize]+data->bufout[b-opp])/2+data->bufout[b])%256;
               }
          //printf("aver ");
               break;
        case 4:if(a==0)// filtre de paeth, ligne 0
                 for(b=1+opp;b<xsize;b++)
                   data->bufout[b+d]=(png_paeth(data->bufout[b-opp+offbufin],0,0)+data->bufout[b+d])%256;
               else// filtre de paeth, les autre lignes
               {
                 for(b=1+d;b<1+opp+d;b++)
                   data->bufout[b]=(png_paeth(0,data->bufout[b-xsize],0)+data->bufout[b])%256;
                 for(b=1+opp+d;b<xsize+d;b++)
                   data->bufout[b]=(png_paeth(data->bufout[b-opp],data->bufout[b-xsize],data->bufout[b-xsize-opp])+data->bufout[b])%256;
               }
          //printf("paeth ");

      }

     /*     if (data->bufout[a*xsize+offbufin]==1)// filtre differentiel horizontal
        for(b=1+opp;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=(data->bufout[a*xsize+b-opp+offbufin]+data->bufout[a*xsize+b+offbufin])%256;
      if ((data->bufout[a*xsize+offbufin]==2)&&(a>0))// filtre differentiel vertical
        for(b=1;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=(data->bufout[(a-1)*xsize+b+offbufin]+data->bufout[a*xsize+b+offbufin])%256;
      if ((data->bufout[a*xsize+offbufin]==3)&&(a==0))// filtre differentiel average, ligne 0
        for(b=1+opp;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=(data->bufout[a*xsize+b-opp+offbufin]/2+data->bufout[a*xsize+b+offbufin])%256;
      if ((data->bufout[a*xsize+offbufin]==3)&&(a>0))// filtre differentiel average, les autre
      {
        for(b=1;b<1+opp;b++)
          data->bufout[a*xsize+b+offbufin]=(data->bufout[(a-1)*xsize+b+offbufin]/2+data->bufout[a*xsize+b+offbufin])%256;
        for(b=1+opp;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=((data->bufout[(a-1)*xsize+b+offbufin]+data->bufout[a*xsize+b-opp+offbufin])/2+data->bufout[a*xsize+b+offbufin])%256;
      }
      if ((data->bufout[a*xsize+offbufin]==4)&&(a==0))// filtre de paeth, ligne 0
        for(b=1+opp;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=(png_paeth(data->bufout[b-opp+offbufin],0,0)+data->bufout[a*xsize+b+offbufin])%256;
      if ((data->bufout[a*xsize+offbufin]==4)&&(a>0))// filtre de paeth, les autre
      {
        for(b=1;b<1+opp;b++)
          data->bufout[a*xsize+b+offbufin]=(png_paeth(0,data->bufout[(a-1)*xsize+b+offbufin],0)+data->bufout[a*xsize+b+offbufin])%256;
        for(b=1+opp;b<xsize;b++)
          data->bufout[a*xsize+b+offbufin]=(png_paeth(data->bufout[a*xsize+b-opp+offbufin],data->bufout[(a-1)*xsize+b+offbufin],data->bufout[(a-1)*xsize+b-opp+offbufin])+data->bufout[a*xsize+b+offbufin])%256;
      }*/
}
    for(a=0;a<hd2.y;a++)
      for(b=1;b<xsize;b++)
        data->bufout[a*(xsize-1)+b-1+offbufin]=data->bufout[a*xsize+b+offbufin];//decalage des lignes, suppression de l'octet de numero de filtre
    offbufin+=png_calclenbufout(hd2);
  }
}

int png_bytetoint(unsigned char oct,int num,int len)
{
  int decal,mask,ret;
  decal=1<<(8-(num+1)*len);
  mask=(1<<(2,len))-1;
  ret=(oct&(mask*decal))/decal;
  return ret;
}

unsigned char *png_palettise(png_img *data)
{
  int a,b,c,d,nb,alpha,r,v,bl,offbufin,offy,offx,xsize;// le desentrelacement est compris dans la palettisation
  int Starting_Row[]= { 0, 0, 0, 4, 0, 2, 0, 1 };
  int Starting_Col[]= { 0, 0, 4, 0, 2, 0, 1, 0 };
  int Row_Increment[]={ 1, 8, 8, 8, 4, 4, 2, 2 };
  int Col_Increment[]={ 1, 8, 8, 4, 4, 2, 2, 1 };
  png_ihdr hd2;
  unsigned char *ret;
  if ((data->ihdr.coul&4)||(data->trns.nbre))
    ret=new unsigned char[data->ihdr.x*data->ihdr.y*4];
  else
    ret=new unsigned char[data->ihdr.x*data->ihdr.y*3];
  offbufin=0;
  if (data->ihdr.entrel==1)
  {
    d=1;
    nb=8;
  }
  else
  {
    d=0;
    nb=1;
  }
  for(;d<nb;d++)
  {
    hd2=png_ihdr_interlace(data->ihdr,d);
    xsize=((hd2.x*hd2.ech)/8);
    if ((hd2.x*hd2.ech)%8>0) xsize++;
	//printf("hd2.coul:%d\r\n",hd2.coul);
    if (hd2.coul==0)// niveau de gris 1->16 bits
    {
      for(a=0;a<hd2.y;a++)
      {
//				tete beche
//        offy=(data->ihdr.y-1-(a*Row_Increment[d]+Starting_Row[d]))*data->ihdr.x;
        offy=(a*Row_Increment[d]+Starting_Row[d])*data->ihdr.x;
        for(b=0;b<hd2.x;b++)
        {
          offx=b*Col_Increment[d]+Starting_Col[d];
          c=png_bytetoint(data->bufout[a*xsize+(b*hd2.ech)/8+offbufin],((b*hd2.ech)%8)/hd2.ech,min(hd2.ech,8));
          alpha=((unsigned)c==data->trns.entry[0])?0:255;
          c=c*255/((1<<min(hd2.ech,8))-1);
          if (data->trns.nbre==0)
          {
            ret[(offy+offx)*3]=c;
            ret[(offy+offx)*3+1]=c;
            ret[(offy+offx)*3+2]=c;
          }
          else
          {
            ret[(offy+offx)*4]=c;
            ret[(offy+offx)*4+1]=c;
            ret[(offy+offx)*4+2]=c;
            if (hd2.ech==16)
            {
              c=data->bufout[a*xsize+b*2+offbufin]*256+data->bufout[a*xsize+b*2+offbufin+1];
              alpha=((unsigned)c==data->trns.entry[0])?0:255;
            }
            ret[(offy+offx)*4+3]=alpha;
          }
        }
      }
    }
    if (hd2.coul==2)// RVB 8/16 bits
    {
      for(a=0;a<hd2.y;a++)
      {
//				tete beche
//        offy=(data->ihdr.y-1-(a*Row_Increment[d]+Starting_Row[d]))*data->ihdr.x;
        offy=(a*Row_Increment[d]+Starting_Row[d])*data->ihdr.x;
        for(b=0;b<hd2.x;b++)
        {
          offx=b*Col_Increment[d]+Starting_Col[d];
          if (data->trns.nbre==0)
          {
            ret[(offy+offx)*3]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+offbufin];
            ret[(offy+offx)*3+1]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+hd2.ech/8+offbufin];
            ret[(offy+offx)*3+2]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+(hd2.ech/8)*2+offbufin];
          }
          else
          {
            ret[(offy+offx)*4]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+offbufin];
            ret[(offy+offx)*4+1]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+hd2.ech/8+offbufin];
            ret[(offy+offx)*4+2]=data->bufout[(a*xsize+(b*hd2.ech)/8)*3+(hd2.ech/8)*2+offbufin];
            if (hd2.ech==16)
            {
              r=data->bufout[(a*xsize+b*2)*3+offbufin]*256+data->bufout[(a*xsize+b*2)*3+offbufin+1];
              v=data->bufout[(a*xsize+b*2)*3+offbufin+2]*256+data->bufout[(a*xsize+b*2)*3+offbufin+3];
              bl=data->bufout[(a*xsize+b*2)*3+offbufin+4]*256+data->bufout[(a*xsize+b*2)*3+offbufin+5];
            }
            else
            {
              r=data->bufout[(a*xsize+b)*3+offbufin];
              v=data->bufout[(a*xsize+b)*3+offbufin+1];
              bl=data->bufout[(a*xsize+b)*3+offbufin+2];
            }
            alpha=(((unsigned)r==data->trns.entry[0])&&((unsigned)v==data->trns.entry[1])&&((unsigned)bl==data->trns.entry[2]))?0:255;
            ret[(offy+offx)*4+3]=alpha;
          }
        }
      }
    }
    if (hd2.coul==3)// RVB palette 1->8 bits
    {
      for(a=0;a<hd2.y;a++)
      {
//				tete beche
//        offy=(data->ihdr.y-1-(a*Row_Increment[d]+Starting_Row[d]))*data->ihdr.x;
        offy=(a*Row_Increment[d]+Starting_Row[d])*data->ihdr.x;
        for(b=0;b<hd2.x;b++)
        {
          offx=b*Col_Increment[d]+Starting_Col[d];
          c=png_bytetoint(data->bufout[a*xsize+(b*hd2.ech)/8+offbufin],((b*hd2.ech)%8)/hd2.ech,hd2.ech);
          if (data->trns.nbre==0)
          {
            ret[(offy+offx)*3]=data->plte.coul[c][0];
            ret[(offy+offx)*3+1]=data->plte.coul[c][1];
            ret[(offy+offx)*3+2]=data->plte.coul[c][2];
          }
          else
          {
            ret[(offy+offx)*4]=data->plte.coul[c][0];
            ret[(offy+offx)*4+1]=data->plte.coul[c][1];
            ret[(offy+offx)*4+2]=data->plte.coul[c][2];
            ret[(offy+offx)*4+3]=data->trns.entry[c];
          }
        }
      }
    }
    if (hd2.coul==4)// niveau de gris + alpha, 8/16bits
    {
      for(a=0;a<hd2.y;a++)
      {
//				tete beche
//        offy=(data->ihdr.y-1-(a*Row_Increment[d]+Starting_Row[d]))*data->ihdr.x;
        offy=(a*Row_Increment[d]+Starting_Row[d])*data->ihdr.x;
        for(b=0;b<hd2.x;b++)
        {
          offx=b*Col_Increment[d]+Starting_Col[d];
          c=data->bufout[(a*xsize+(b*hd2.ech)/8)*2+offbufin];
          ret[(offy+offx)*4]=c;
          ret[(offy+offx)*4+1]=c;
          ret[(offy+offx)*4+2]=c;
          c=data->bufout[(a*xsize+(b*hd2.ech)/8)*2+hd2.ech/8+offbufin];
          ret[(offy+offx)*4+3]=c;
        }
	  }
    }
    if (hd2.coul==6)// RVB + alpha, 8/16bits
    {
      for(a=0;a<hd2.y;a++)
      {
//				tete beche
//        offy=(data->ihdr.y-1-(a*Row_Increment[d]+Starting_Row[d]))*data->ihdr.x;
        offy=(a*Row_Increment[d]+Starting_Row[d])*data->ihdr.x;
        for(b=0;b<hd2.x;b++)
        {
          offx=b*Col_Increment[d]+Starting_Col[d];
          ret[(offy+offx)*4]=data->bufout[(a*xsize+(b*hd2.ech)/8)*4+offbufin];
          ret[(offy+offx)*4+1]=data->bufout[(a*xsize+(b*hd2.ech)/8)*4+offbufin+hd2.ech/8];
          ret[(offy+offx)*4+2]=data->bufout[(a*xsize+(b*hd2.ech)/8)*4+offbufin+(hd2.ech/8)*2];
          ret[(offy+offx)*4+3]=data->bufout[(a*xsize+(b*hd2.ech)/8)*4+offbufin+(hd2.ech/8)*3];
        }
	  }
    }
    offbufin+=png_calclenbufout(hd2);
  }
  return ret;
}

int png_bitstream2int(unsigned char *bufin,int posi,int len,bool reverse)
{
  int a,ret=0,off;
  if (reverse)
  {
	off =1<<(len-1);
    for(a=posi;a<posi+len;a++)
	{
      if (bufin[a/8]&(1<<(a%8))) ret+=off;
	  off>>=1;
	}
  }
  else
  {
	off=1;
    for(a=posi;a<posi+len;a++)
	{
      if (bufin[a/8]&(1<<(a%8))) ret+=off;
      off<<=1;
	}
  }
  return ret;
}

void png_length2huffman(int *bits,png_huffopti *tab,int len)
{
  int bl_count[33],next_code[33]; //cf RFC 1951, la meme
  int a,b,c;
  c=0;
  for(a=0;a<33;a++)
  {
    bl_count[a]=0;
    next_code[a]=0;
  }
  //printf("{");
  for(a=0;a<len;a++)
  {
    b=bits[a];
  //printf("%d,",b);
	tab[b].indx[bl_count[b]]=a;
    bl_count[b]++;
    if (c<b) c=b;
  }
  //printf("}\r\n");
  b=0;
  bl_count[0]=0;
  for(a=1;a<=c;a++)
  {
    b=2*(b+bl_count[a-1]);
	tab[a].first=b;
	tab[a].len=bl_count[a];
  }
  /*for(a=1;a<=c;a++)
  {
    b=2*(b+bl_count[a-1]);
    next_code[a]=b;
  }
  for(a=0;a<len;a++)
  {
    b=tab[a].bits;
    if (b)
    {
      tab[a].huff=next_code[b];
      next_code[b]++;
    }
    else
      tab[a].huff=-1;
  }*/
}

png_huffcode png_readhuff(unsigned char *bufin,int posi,png_huffopti *tab)
{
  int a,d=0;
  png_huffcode b;
  a=1;
  b.huff=-1;
  do
  {
	d=(d<<1)+((bufin[(posi+a-1)/8]&(1<<((posi+a-1)%8)))?1:0);
    if((d>=tab[a].first)&&(d<(tab[a].first+tab[a].len))) b.huff=tab[a].indx[d-tab[a].first];
    /*if (bitutil[a])
    {
      for(c=0;c<len;c++)
        if ((tab[c].huff==d)&&(tab[c].bits==a)) b.huff=c;
    }*/
    a++;
  }while(b.huff==-1);
  b.bits=a-1;
  return b;
}

void png_inflate(png_img *data)
{
  png_huffcode reponse;
  int dynalithuff[286],dynadisthuff[30],tabhclen[19];
  png_huffopti fixedhuff_r[33],dynalithuff_r[33],dynadisthuff_r[33],tabhclen_r[33];
  int codelength[29][2],codedist[30][2];
  int interlace_stepx[]={ 8, 8, 4, 4, 2, 2, 1 };
  int interlace_stepy[]={ 8, 8, 8, 4, 4, 2, 2 };
  int interlace_offx[]={ 0, 4, 0, 2, 0, 1, 0 };
  int interlace_offy[]={ 0, 0, 4, 0, 2, 0, 1 };
  int ordrhclen[]={16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15};
  int a,b,c,d,bitcounter=0,outcounter=0,storage,hlit,hdist,hclen;
  bool final;
  fixedhuff_r[7].first=0;// 7 bits huffman 0->23          RFC 1951 BTYPE=01
  fixedhuff_r[7].len=24;
  for(a=0;a<24;a++)
    fixedhuff_r[7].indx[a]=a+256; // 256 -> 279

  fixedhuff_r[8].first=48;// 8 bits huffman 48 -> 197
  fixedhuff_r[8].len=150;
  for(a=0;a<144;a++)
    fixedhuff_r[8].indx[a]=a; // 0 -> 143
  for(a=0;a<6;a++)
    fixedhuff_r[8].indx[a+144]=a+280; // 280 -> 285

  fixedhuff_r[9].first=400;// 9 bits huffman 400->511
  fixedhuff_r[9].len=112;
  for(a=0;a<112;a++)
    fixedhuff_r[9].indx[a]=a+144;// 144 -> 255

  /*
  for(a=0;a<33;a++)
    fixedbitutil[a]=false;
  fixedbitutil[7]=true;
  fixedbitutil[8]=true;// indique que les codes de huffman sont sur 7, 8 et 9 bits
  fixedbitutil[9]=true;
  for(a=0;a<144;a++)
  {
    fixedhuff[a].huff=a+48; //8 bits 48->191
    fixedhuff[a].bits=8;
  }
  for(a=144;a<256;a++)
  {
    fixedhuff[a].huff=a+256; // 9 bits 400->511
    fixedhuff[a].bits=9;
  }
  for(a=256;a<280;a++)
  {
    fixedhuff[a].huff=a-256;// 7 bits 0->23
    fixedhuff[a].bits=7;
  }
  for(a=280;a<286;a++)
  {
    fixedhuff[a].huff=a-88;// 8 bits 192->197
    fixedhuff[a].bits=8;
  }*/
  for(a=0;a<8;a++)
    codelength[a][1]=0;//extra bits
  for(a=8;a<12;a++)
    codelength[a][1]=1;
  for(a=12;a<16;a++)
    codelength[a][1]=2;
  for(a=16;a<20;a++)
    codelength[a][1]=3;
  for(a=20;a<24;a++)
    codelength[a][1]=4;
  for(a=24;a<28;a++)
    codelength[a][1]=5;
  codelength[28][1]=0;
  codelength[0][0]=3;//length 3->258
  for(a=1;a<29;a++)
    codelength[a][0]=codelength[a-1][0]+(1<<(2,codelength[a-1][1]));
  codelength[28][0]=258;// c pas 259, voir RFC
  codedist[0][1]=0;
  codedist[1][1]=0;
  codedist[2][1]=0;
  codedist[3][1]=0;
  codedist[4][1]=1;
  codedist[5][1]=1;
  codedist[6][1]=2;
  codedist[7][1]=2;
  codedist[8][1]=3;
  codedist[9][1]=3;
  codedist[10][1]=4;
  codedist[11][1]=4;
  codedist[12][1]=5;
  codedist[13][1]=5;
  codedist[14][1]=6;
  codedist[15][1]=6;
  codedist[16][1]=7;
  codedist[17][1]=7;
  codedist[18][1]=8;
  codedist[19][1]=8;
  codedist[20][1]=9;
  codedist[21][1]=9;
  codedist[22][1]=10;
  codedist[23][1]=10;
  codedist[24][1]=11;
  codedist[25][1]=11;
  codedist[26][1]=12;
  codedist[27][1]=12;
  codedist[28][1]=13;
  codedist[29][1]=13;//extra bits
  codedist[0][0]=1;//distance 1->32768
  for(a=1;a<30;a++)
    codedist[a][0]=codedist[a-1][0]+(1<<(2,codedist[a-1][1]));// les tables statiques sont pretes !
  bitcounter=16;// on saute les 2 premiers caracteres propre a zlib
  do
  {
    final=(png_bitstream2int(data->idat,bitcounter,1,false)==1);
    bitcounter++;
    storage=png_bitstream2int(data->idat,bitcounter,2,false);
    bitcounter+=2;
    //printf("storage:%d\r\n\0",storage);
    switch (storage)
    {
      case 0: // pas de compression
        if (bitcounter%8==0) bitcounter-=8;//si on commence un octet, alors cet octet compte (ne pas le suater)
        b=data->idat[(bitcounter/8)+1]+data->idat[(bitcounter/8)+2]*256;
        for(a=0;a<b;a++)
          data->bufout[outcounter+a]=data->idat[(bitcounter/8)+5+a];
        outcounter+=b;
        bitcounter=(5+b+(bitcounter/8))*8;
      break;
      case 1: // compression sur table fixe
        do
        {
          reponse=png_readhuff(data->idat,bitcounter,fixedhuff_r);
          bitcounter+=reponse.bits;
          if (reponse.huff<256)
          {
            data->bufout[outcounter]=reponse.huff;
            outcounter++;
          }
          if (reponse.huff>256)
          {
            a=codelength[reponse.huff-257][0]+png_bitstream2int(data->idat,bitcounter,codelength[reponse.huff-257][1],false);
            bitcounter+=codelength[reponse.huff-257][1];
            c=png_bitstream2int(data->idat,bitcounter,5,true);
            bitcounter+=5;
            d=codedist[c][0]+png_bitstream2int(data->idat,bitcounter,codedist[c][1],false);
            bitcounter+=codedist[c][1];
            for(c=0;c<a;c++)
            {
              data->bufout[outcounter+c]=data->bufout[outcounter+c%d-d]; //le modulo, selon la RFC, pour qd la longueur depasse la distance, un effet de bouclage apparait
            }
            outcounter+=a;
          }
        }while(reponse.huff!=256);
      break;
      case 2://decompression sur table dynamique, construction de la table
        hlit=png_bitstream2int(data->idat,bitcounter,5,false)+257;
        bitcounter+=5;
		//printf("hlit:%d\r\n\0",hlit);
        hdist=png_bitstream2int(data->idat,bitcounter,5,false)+1;
        bitcounter+=5;
		//printf("hdist:%d\r\n\0",hdist);
        hclen=png_bitstream2int(data->idat,bitcounter,4,false)+4;
        bitcounter+=4;
		//printf("hclen:%d\r\n\0",hclen);
        for(a=0;a<19;a++) //raz
          tabhclen[a]=0;
        /*for(a=0;a<33;a++) //raz
        {
          dynabitutilhclen[a]=false;
          dynabitutillit[a]=false;
          dynabitutildist[a]=false;
        }*/
		//printf("tabhclen {\0");
        for(a=0;a<hclen;a++)
		{
          tabhclen[ordrhclen[a]]=png_bitstream2int(data->idat,bitcounter+a*3,3,false);
		//printf("%d,\0",tabhclen[ordrhclen[a]]);
		}
		//printf("}\r\n\0");
        bitcounter+=hclen*3;
        //for(a=0;a<19;a++)
          //dynabitutilhclen[tabhclen[a].bits]=true;
        png_length2huffman(tabhclen,tabhclen_r,19);
        for(a=0;a<286;a++)
          dynalithuff[a]=0;
        for(a=0;a<30;a++)
          dynadisthuff[a]=0;
        a=0;
        while(a<hlit)
        {
          reponse=png_readhuff(data->idat,bitcounter,tabhclen_r);
          bitcounter+=reponse.bits;
          if (reponse.huff<16)
          {
            dynalithuff[a]=reponse.huff;
            a++;
          }
          if (reponse.huff==16)
          {
            b=png_bitstream2int(data->idat,bitcounter,2,false)+3;
            bitcounter+=2;
            for(c=0;c<b;c++)
              dynalithuff[a+c]=dynalithuff[a-1];
            a+=b;
          }
          if (reponse.huff==17)
          {
            b=png_bitstream2int(data->idat,bitcounter,3,false)+3;
            bitcounter+=3;
            for(c=0;c<b;c++)
              dynalithuff[a+c]=0;
            a+=b;
          }
          if (reponse.huff==18)
          {
            b=png_bitstream2int(data->idat,bitcounter,7,false)+11;
            bitcounter+=7;
            for(c=0;c<b;c++)
              dynalithuff[a+c]=0;
            a+=b;
          }
        }
        //for(a=0;a<286;a++)
          //dynabitutillit[dynalithuff[a].bits]=true;
        png_length2huffman(dynalithuff,dynalithuff_r,286);
        a=0;
        while(a<hdist)
        {
          reponse=png_readhuff(data->idat,bitcounter,tabhclen_r);
          bitcounter+=reponse.bits;
          if (reponse.huff<16)
          {
            dynadisthuff[a]=reponse.huff;
            a++;
          }
          if (reponse.huff==16)
          {
            b=png_bitstream2int(data->idat,bitcounter,2,false)+3;
            bitcounter+=2;
            for(c=0;c<b;c++)
              dynadisthuff[a+c]=dynadisthuff[a-1];
            a+=b;
          }
          if (reponse.huff==17)
          {
            b=png_bitstream2int(data->idat,bitcounter,3,false)+3;
            bitcounter+=3;
            for(c=0;c<b;c++)
              dynadisthuff[a+c]=0;
            a+=b;
          }
          if (reponse.huff==18)
          {
            b=png_bitstream2int(data->idat,bitcounter,7,false)+11;
            bitcounter+=7;
            for(c=0;c<b;c++)
              dynadisthuff[a+c]=0;
            a+=b;
          }
        }
        //for(a=0;a<30;a++)
          //dynabitutildist[dynadisthuff[a]]=true;
		//printf("dynadisthuff\r\n");
        png_length2huffman(dynadisthuff,dynadisthuff_r,30);
        do
        {
          reponse=png_readhuff(data->idat,bitcounter,dynalithuff_r);
          bitcounter+=reponse.bits;
          if (reponse.huff<256)
          {
            data->bufout[outcounter]=reponse.huff;
            outcounter++;
          }
          if (reponse.huff>256)
          {
            a=codelength[reponse.huff-257][0]+png_bitstream2int(data->idat,bitcounter,codelength[reponse.huff-257][1],false);
            bitcounter+=codelength[reponse.huff-257][1];
            reponse=png_readhuff(data->idat,bitcounter,dynadisthuff_r);
            bitcounter+=reponse.bits;
            d=codedist[reponse.huff][0]+png_bitstream2int(data->idat,bitcounter,codedist[reponse.huff][1],false);
            bitcounter+=codedist[reponse.huff][1];
            for(c=0;c<a;c++)
              data->bufout[outcounter+c]=data->bufout[outcounter+c%d-d]; //le modulo, selon la RFC, pour qd la longueur depasse la distance, un effet de bouclage apparait
            outcounter+=a;
          }
        }while(reponse.huff!=256);
      break;
      default:final=1;// mode 3 ou autre, erreur dans le flux, terminaison brute (avec possibilité de plantage)
      break;
    }
  }while(!final);
}

png_img *png_extract_bloc(char *name)
{
  png_img *imagpng=new png_img;
  FILE *fich;
  int a,lenbloc,lenidat=0,lenbufout;
  unsigned char *temp,*bloc;
  char ordr[]={0,0,0,0,0};
  unsigned char crc32[]={0,0,0,0};
  for(a=0;a<256;a++)
  {
    imagpng->plte.coul[a][0]=0;
    imagpng->plte.coul[a][1]=0;
    imagpng->plte.coul[a][2]=0;
    imagpng->trns.entry[a]=255;
  }
  imagpng->plte.nbre=0;
  imagpng->trns.nbre=0;
  fich=fopen(name,"rb");
  if (png_sign(fich))
  {
    while((strcomp(ordr,"IEND\0")!=0) && (feof(fich)==0))
    {
      lenbloc=png_extract_int(fich);
      if (lenbloc>=0)//protection contre les mauvais fichiers (acdsee generation, pas d'IEND)
      {
        bloc=new unsigned char[lenbloc+8]; // delete en bas
        fread(bloc,1,lenbloc+8,fich);// +8: ordre 4 char + CRC32 4 char
        for(a=0;a<4;a++)
          ordr[a]=(char)bloc[a];
      }
      else
      {
          ordr[0]='I';
          ordr[1]='E';
          ordr[2]='N';
          ordr[3]='D';
      }
      if (!strcomp(ordr,"IHDR\0"))
      {
        imagpng->ihdr.x=png_extract_int(&(bloc[4]));
        imagpng->ihdr.y=png_extract_int(&(bloc[8]));
        imagpng->ihdr.ech=bloc[12];
        imagpng->ihdr.coul=bloc[13];
        imagpng->ihdr.compr=bloc[14];
        imagpng->ihdr.filtre=bloc[15];
        imagpng->ihdr.entrel=bloc[16];
        if (imagpng->ihdr.entrel==1)
        {
          lenbufout=0;
          for(a=1;a<8;a++)
            lenbufout+=png_calclenbufout(png_ihdr_interlace(imagpng->ihdr,a));
        }
        else
          lenbufout=png_calclenbufout(imagpng->ihdr);
        imagpng->bufout=new unsigned char[lenbufout];
      }
      if (!strcomp(ordr,"PLTE\0"))
      {
        imagpng->plte.nbre=lenbloc/3;
        for(a=0;a<imagpng->plte.nbre;a++)
        {
          imagpng->plte.coul[a][0]=bloc[4+a*3];
          imagpng->plte.coul[a][1]=bloc[4+a*3+1];
          imagpng->plte.coul[a][2]=bloc[4+a*3+2];
        }
      }
      if (!strcomp(ordr,"IDAT\0"))
      {
        temp=imagpng->idat; //copie le pointeur
        imagpng->idat=new unsigned char[lenidat+lenbloc];
        for(a=0;a<lenidat;a++)
          imagpng->idat[a]=temp[a]; //copie reelle
        for(a=0;a<lenbloc;a++)//ajout de l'IDAT au groupe
          imagpng->idat[a+lenidat]=bloc[4+a];
        if (lenidat>0) delete[] temp;
        lenidat+=lenbloc;// a ce stade, l'image est encore compressé, on a juste rassemblé le flux zlib
      }
      if (!strcomp(ordr,"tRNS\0"))
      {
        switch(imagpng->ihdr.coul)//suppose que le IHDR soit deja defini (ok dans le cas normal)
        {
        case 0://niveau de gris
          imagpng->trns.entry[0]=bloc[4]*256+bloc[5];//valeur du gris sur 16 bits
          imagpng->trns.nbre=1;
        break;
        case 2://RVB
          imagpng->trns.entry[0]=bloc[4]*256+bloc[5];//valeur du rouge sur 16 bits
          imagpng->trns.entry[1]=bloc[6]*256+bloc[7];//valeur du vert sur 16 bits
          imagpng->trns.entry[2]=bloc[8]*256+bloc[9];//valeur du bleu sur 16 bits
          imagpng->trns.nbre=1;
          //printf("r:%d v:%d b:%d\r\n",imagpng->trns.entry[0],imagpng->trns.entry[1],imagpng->trns.entry[2]);
        break;
        case 3://palette
          for(a=0;a<lenbloc;a++)// valeur alpha pour les entrees de palettes
            imagpng->trns.entry[a]=bloc[4+a];
          imagpng->trns.nbre=lenbloc;
        break;
        default ://autre modes, le tRNS est illegal (canal alpha)
        break;
        }
      }
      if (lenbloc>=0) delete[] bloc;
    }
    fclose(fich);
  }
  else
  {
    if (fich) fclose(fich);
	delete imagpng;
	imagpng=NULL;
  }
  return imagpng;
}
