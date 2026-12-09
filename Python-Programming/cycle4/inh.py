class publisher:
    def __init__(self,name):
        self.name = name

    def display(self):
        print("Publisher Name:",self.name)

class Book(publisher):
    def __init__(self,name,title,author):
        super().__init__(name)
        self.title = title
        self.author = author

    def display(self):
        print("Publisher Name:",self.name)
        print("Book Title:",self.title)
        print("Author:",self.author)

class Python(Book):
    def __init__(self,name,title,author,price,no_of_pages):
        super().__init__(name,title,author)
        self.price = price
        self.no_of_pages = no_of_pages

    def display(self):
        super().display()
        print("price:",self.price)
        print("Number of pages:",self.no_of_pages)

p = Python("ABBC Publications","Python Programming","John",450,300)
p.display()
