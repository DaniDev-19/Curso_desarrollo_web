// const AcaCode = [
//     {   
//         id: 1,
//         title:"AcaCode Academy",
//         description: "AcaCode Academy Enfocada en la Guía del Entorno Tecnológico y Tecnologías emergentes. Cuenta con Profesionales Capacitados para la Fomentación y capacitación por diversas ramas a traves de cursos, especialades. Contando asi con las instalaciones adecuadas dando asi una adecuada facilidad a sus cursantes. Todos los cursos son avalados en donde a traves de ellos puedes conseguir certificados que sumen un gran peso, complementando tu conocimiento para ayudarte a crecer y ser mejor profesional",
//         sedes: [
//             {
//                 id: 1,
//                 ubicacion: "San Felipe",
//             },
//             {
//                 id: 2,
//                 ubicacion: "Independencia",
//             },  
//         ],
//         tutores: [
//             {
//                 id: 1,
//                 name: "Jesus Daniel Perdomo Ramirez", 
//                 curso: "Fundamentos de Programación & Desarrollo Web Cloud - On-Premise", 
//             },
//             {
//                 id: 2,
//                 name:"Jenniref Paiva",
//                 curso: "Big Data - Bases de Datos Relacionales - No Relacionales"
//             }
//         ],
//     }
// ];


const prueba = "examen 1 ";
const numero = 0; 
const boolean = false; 
const lista = ["jefferson", "ricardo", "zidane"]; 
const objetos = [
    {
        id:1,
        name: "ricardo",

    },
    {
        id:2,
        name:"jefferson",
    },
    {
        id:3,
        name:"zidane",
    }
];



const info = lista;

// for(let i = 0; i < lista.length ; i++){
//     lista.length  === 1 ? console.log("pase") : console.log("no pase");
//     // console.log("PRUEBA");
// }

async function prueba3 (a , b ) {
    await a + b;
};

const prueba1 = () => {
    return console.log("function 2");
}

prueba1();




// AcaCode.map(i => console.log(i));

// const info = AcaCode[0];

// document.getElementById("title").textContent = info.title;
// document.getElementById("description").textContent = info.description;
// document.getElementById("sedes").textContent = info.sedes.map(sede => sede.ubicacion).join(",  ");
// document.getElementById("name_tutor").textContent = info.tutores.map(tutores => `${tutores.name} - (${tutores.curso})`).join("  || ");

// function Request () {
//     fetch(AcaCode){
//     return rows.json;
// };
// }