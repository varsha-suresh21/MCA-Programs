class time:
    def __init__(self,hr,m,s):
        self.__hr = hr
        self.__m = m
        self.__s = s

    def __add__(self,other):
        hr = self.__hr + other.__hr
        m = self.__m + other.__m
        s = self.__s + other.__s

        hr = hr + m//60
        m = m %60
        return(hr,m,s)
        m = m + s//60
        s = s%60

        
t1 = time(10,20,50)
t2 = time(5,50,10)
print(t1 + t2)
