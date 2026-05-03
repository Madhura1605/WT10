const express = require("express");
const router = express.Router();
const db = require("../db");

// ➤ Insert student
router.post("/add", (req, res) => {
    const { name, email, course } = req.body;

    const sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
    
    db.query(sql, [name, email, course], (err, result) => {
        if (err) {
            return res.status(500).json(err);
        }
        res.json({ message: "Student added successfully" });
    });
});

// ➤ Get all students
router.get("/", (req, res) => {
    const sql = "SELECT * FROM students";

    db.query(sql, (err, results) => {
        if (err) {
            return res.status(500).json(err);
        }
        res.json(results);
    });
});

module.exports = router;