package com.example;

import org.springframework.web.bind.annotation.*;
import java.util.*;

@RestController
@RequestMapping("/employees")
public class EmployeeController {
    private List<Employee> employees = new ArrayList<>();
    private Long idCounter = 1L;

    @PostMapping
    public Employee add(@RequestBody Employee e) {
        e.setId(idCounter++);
        employees.add(e);
        return e;
    }

    @GetMapping
    public List<Employee> list() {
        return employees;
    }
}
