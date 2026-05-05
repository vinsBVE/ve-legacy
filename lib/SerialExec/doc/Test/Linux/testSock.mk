#Library name
NAME := testSock

CXX := g++
CXXFLAGS := 
OBJ := ../Sources/application.o

all: clear $(NAME)

clear:
	clear

$(NAME): $(OBJ)
	@echo Building $@ ...
	$(CXX) $(CXXFLAGS) -o $(NAME) $(OBJ) -lrt -lpthread -ldl -lSock -lIris

application.o: ../Sources/application.cpp 


clean:
	@echo "Cleaning libraries, object and binary files"
	rm -f *.o $(NAME)*
