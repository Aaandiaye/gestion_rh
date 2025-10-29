import { useState, useEffect } from "react";
import axios from "axios";

function EmployeList() {
  const [employes, setEmployes] = useState([]); // <-- état (state)
  const [loading, setLoading] = useState(true);

  // useEffect = exécuter du code au chargement du composant
  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/employes")
      .then((res) => res.json())
      .then((data) => {
        setEmployes(data);
        setLoading(false);
      })
      .catch((err) => console.error(err));
  }, []);

  if (loading) {
    return <p className="text-gray-600 text-center mt-10">Chargement...</p>;
  }

  return (
    <div className="max-w-3xl mx-auto mt-10 bg-white shadow rounded-lg p-6">
      <h1 className="text-2xl font-bold mb-4 text-gray-800">Liste des employés</h1>
      {/* <ul className="divide-y divide-gray-200">
        {employes.map((employe) => (
          <li key={employe.id} className="py-2 flex justify-between">
            <span>{employe.prenom} {employe.nom}</span>
            <span className="text-gray-500">{employe.email}</span>
          </li>
        ))}
      </ul> */}
    </div>
  );
}

export default EmployeList;
