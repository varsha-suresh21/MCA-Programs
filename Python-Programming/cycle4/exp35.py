class Rectangle:
    def __init__(self, length, width):
        self.__length = length
        self.__width = width

    def area(self):
        return self.__length * self.__width

    def __lt__(self, other):
        return self.area() < other.area()


r1 = Rectangle(5, 4)
r2 = Rectangle(6, 5)

if r1 < r2:
    print("Rectangle 1 has smaller area")
else:
    print("Rectangle 1 does not have smaller area")
