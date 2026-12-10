let name = 'omar'
console.log(name)
let stars = 5
console.log(stars)

const skills = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Python']

skills.forEach(skill => {
    console.log(skill)
})


function greet(name) {
    console.log(`Hello, ${name}!`)
}

class User{
    constructor(name, age){
        this.name = name
        this.age = age
    }
}

const user1 = new User('Omar', 25)
console.log(user1.name)

if(stars > 3){
    console.log('You have more than 3 stars!')
}else{
    console.log('You have 3 or fewer stars.')
}

class project{
    static createProject(name){
        return new project(name)
    }
}

console.log(project.createProject('hello'))